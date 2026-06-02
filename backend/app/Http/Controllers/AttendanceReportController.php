<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\WorkShift;
use App\Services\PerformanceCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AttendanceReportController extends Controller
{
    private const WFH_CUTOFF_TIME = '09:30:00';

    protected PerformanceCalculationService $performance;

    public function __construct(PerformanceCalculationService $performance)
    {
        $this->performance = $performance;
    }

    public function index(Request $request)
    {
        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
        $employeeId = $request->input('employee_id');
        $lateRule = $request->input('late_rule');

        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $selfEmployee = null;

        if (! $isAdmin && $user) {
            $selfEmployee = Employee::findForUser($user);

            if ($selfEmployee) {
                $employeeId = $selfEmployee->id;
            } else {
                $employeeId = null;
            }
        }

        $employee = null;
        $rows = [];
        $summaryLateMinutes = 0;
        $summaryOvertimeMinutes = 0;
        $summaryLeave = [
            'SAKIT' => 0,
            'IZIN' => 0,
            'CUTI' => 0,
            'ALPA' => 0,
        ];

        if ($employeeId) {
            $employeeIdInt = (int) $employeeId;

            [$employee, $rows] = $this->buildData($employeeIdInt, $year, $month, $lateRule);
            if ($employee->isKomisioner()) {
                $employee = null;
                $rows = [];
                $employeeId = null;
            }

            $results = $employeeId ? $this->performance->calculate($year, $month, [$employeeIdInt], $lateRule) : [];
            $totals = collect($results)->firstWhere('employee_id', $employeeIdInt);

            if ($totals) {
                $summaryLateMinutes = (int) ($totals['total_late_minutes'] ?? 0);
                $summaryOvertimeMinutes = (int) ($totals['total_overtime_minutes'] ?? 0);
            }

            $flat = collect($rows)->flatten(1);

            foreach ($flat as $day) {
                $status = $day['status'] ?? '';
                if ($status === 'SAKIT') {
                    $summaryLeave['SAKIT']++;
                } elseif ($status === 'IZIN' || $status === 'IZIN MASUK TERLAMBAT' || $status === 'PULANG CEPAT') {
                    $summaryLeave['IZIN']++;
                } elseif ($status === 'CUTI') {
                    $summaryLeave['CUTI']++;
                } elseif (in_array($status, ['ALPA', 'TIDAK ABSEN MASUK', 'TIDAK ABSEN PULANG', 'TANPA KETERANGAN'], true)) {
                    $summaryLeave['ALPA']++;
                }
            }
        }

        $employees = $isAdmin
            ? Employee::query()
                ->whereDoesntHave('type', function ($q) {
                    $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
                })
                ->orderByRaw('COALESCE(sort_order, 999999)')
                ->orderBy('name')
                ->get()
            : ($selfEmployee ? collect([$selfEmployee]) : collect());

        return view('reports.attendance', compact(
            'employees',
            'employee',
            'rows',
            'year',
            'month',
            'employeeId',
            'lateRule',
            'summaryLateMinutes',
            'summaryOvertimeMinutes',
            'summaryLeave'
        ));
    }

    public function pdf(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $year = (int) $request->input('year');
        $month = (int) $request->input('month');
        $employeeId = (int) $request->input('employee_id');
        $lateRule = $request->input('late_rule');

        if ($year < 2000 || $year > 2100 || $month < 1 || $month > 12) {
            $message = 'Parameter bulan/tahun tidak valid.';
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }
            abort(422, $message);
        }

        if (! $isAdmin && $user) {
            $selfEmployeeId = Employee::findIdForUser($user);

            if (! $selfEmployeeId) {
                abort(403);
            }

            $employeeId = (int) $selfEmployeeId;
        }

        [$employee, $rows] = $this->buildData($employeeId, $year, $month, $lateRule);
        if ($employee->isKomisioner()) {
            $message = 'Akun Komisioner tidak memiliki akses Daftar Hadir.';
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }
            abort(404);
        }

        $results = $this->performance->calculate($year, $month, [$employeeId], $lateRule);
        $totals = collect($results)->firstWhere('employee_id', $employeeId);

        $summaryLateMinutes = $totals ? (int) ($totals['total_late_minutes'] ?? 0) : 0;
        $summaryOvertimeMinutes = $totals ? (int) ($totals['total_overtime_minutes'] ?? 0) : 0;

        $summaryLeave = [
            'SAKIT' => 0,
            'IZIN' => 0,
            'CUTI' => 0,
            'ALPA' => 0,
        ];

        $flat = collect($rows)->flatten(1);

        foreach ($flat as $day) {
            $status = $day['status'] ?? '';
            if ($status === 'SAKIT') {
                $summaryLeave['SAKIT']++;
            } elseif ($status === 'IZIN' || $status === 'IZIN MASUK TERLAMBAT' || $status === 'PULANG CEPAT') {
                $summaryLeave['IZIN']++;
            } elseif ($status === 'CUTI') {
                $summaryLeave['CUTI']++;
            } elseif (in_array($status, ['ALPA', 'TIDAK ABSEN MASUK', 'TIDAK ABSEN PULANG', 'TANPA KETERANGAN'], true)) {
                $summaryLeave['ALPA']++;
            }
        }

        $pdf = Pdf::loadView('reports.attendance_pdf', [
            'employee' => $employee,
            'rows' => $rows,
            'year' => $year,
            'month' => $month,
            'summaryLateMinutes' => $summaryLateMinutes,
            'summaryOvertimeMinutes' => $summaryOvertimeMinutes,
            'summaryLeave' => $summaryLeave,
        ])->setPaper([0, 0, 595.28, 935.43], 'landscape');

        $fileName = 'daftar_hadir_' . $employee->name . '_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($fileName);
    }

    public function excel(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $year = (int) $request->input('year');
        $month = (int) $request->input('month');
        $employeeId = (int) $request->input('employee_id');
        $lateRule = $request->input('late_rule');

        if ($year < 2000 || $year > 2100 || $month < 1 || $month > 12) {
            $message = 'Parameter bulan/tahun tidak valid.';
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }
            abort(422, $message);
        }

        if (! $isAdmin && $user) {
            $selfEmployeeId = Employee::findIdForUser($user);

            if (! $selfEmployeeId) {
                abort(403);
            }

            $employeeId = (int) $selfEmployeeId;
        }

        [$employee, $rows] = $this->buildData($employeeId, $year, $month, $lateRule);
        if ($employee->isKomisioner()) {
            $message = 'Akun Komisioner tidak memiliki akses Daftar Hadir.';
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }
            abort(404);
        }

        $xlsxPath = $this->buildAttendanceDetailXlsx($employee, $rows, $year, $month);
        $fileName = 'daftar_hadir_' . $employee->name . '_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.xlsx';

        return response()->streamDownload(function () use ($xlsxPath) {
            readfile($xlsxPath);
            @unlink($xlsxPath);
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function dailyRecapPdf(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $selfEmployeeId = null;
        if (! $user->isAdmin()) {
            if (! $user->isEmployee()) {
                abort(403);
            }

            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId) {
                abort(403);
            }
        }

        $date = $request->input('date', Carbon::today()->toDateString());
        $prevDate = Carbon::parse($date)->subDay()->toDateString();
        $nextDate = Carbon::parse($date)->addDay()->toDateString();
        
        $employeesQuery = Employee::query()
            ->with('type')
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->select(['id', 'name', 'position', 'employee_type_id']);

        if ($selfEmployeeId) {
            $employeesQuery->whereKey($selfEmployeeId);
        }

        $employees = $employeesQuery->get();

        $attendances = Attendance::where('date', $date)
            ->when($selfEmployeeId, fn ($q) => $q->where('employee_id', $selfEmployeeId))
            ->get()
            ->keyBy('employee_id');
        $attendancesPrev = Attendance::where('date', $prevDate)
            ->when($selfEmployeeId, fn ($q) => $q->where('employee_id', $selfEmployeeId))
            ->get()
            ->keyBy('employee_id');
        $attendancesNext = Attendance::where('date', $nextDate)
            ->when($selfEmployeeId, fn ($q) => $q->where('employee_id', $selfEmployeeId))
            ->get()
            ->keyBy('employee_id');

        $scheduleToday = EmployeeSchedule::with('shift')
            ->where('date', $date)
            ->when($selfEmployeeId, fn ($q) => $q->where('employee_id', $selfEmployeeId))
            ->get()
            ->keyBy('employee_id');
        $schedulePrev = EmployeeSchedule::with('shift')
            ->where('date', $prevDate)
            ->when($selfEmployeeId, fn ($q) => $q->where('employee_id', $selfEmployeeId))
            ->get()
            ->keyBy('employee_id');
        
        $data = $employees->map(function($emp) use ($attendances, $attendancesPrev, $attendancesNext, $scheduleToday, $schedulePrev) {
            $att = $attendances->get($emp->id);
            $attPrev = $attendancesPrev->get($emp->id);
            $attNext = $attendancesNext->get($emp->id);

            $crossToday = $this->shiftCrossesMidnight($scheduleToday->get($emp->id));
            $crossPrev = $this->shiftCrossesMidnight($schedulePrev->get($emp->id));
            [$checkIn, $checkOut] = $this->resolveOvernightCheckTimes($emp, $attPrev, $att, $attNext, $crossToday, $crossPrev);
            
            $isIos = false;
            if ($att) {
                if ($att->correction_reason === 'Absen Manual Pengguna IOS') {
                    $isIos = true;
                } elseif ($att->method === 'mobile' && str_contains(strtolower($att->admin_notes ?? ''), 'ios')) {
                    $isIos = true;
                }
            }

            $status = $att?->status ?? 'absent';
            if ($att) {
                if ($checkIn && ! $checkOut) {
                    $status = 'TIDAK ABSEN PULANG';
                } elseif (! $checkIn && $checkOut) {
                    $status = 'TIDAK ABSEN MASUK';
                } elseif (! $checkIn && ! $checkOut) {
                    $status = 'absent';
                }
            }

            return [
                'name' => $emp->name,
                'position' => $emp->position,
                'check_in' => $checkIn?->format('H:i'),
                'check_out' => $checkOut?->format('H:i'),
                'status' => $status,
                'notes' => $att?->admin_notes ?: ($att?->notes && !str_contains($att->notes, '/') ? $att->notes : '-'),
                'is_ios' => $isIos,
                'method' => $att?->method,
            ];
        });

        $pdf = Pdf::loadView('reports.daily_recap_pdf', [
            'date' => $date,
            'data' => $data,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('rekap_harian_' . $date . '.pdf');
    }

    public function attendanceEditingPdf(Request $request)
    {
        $this->ensureAdmin();

        $employeeId = (int) $request->input('employee_id', 0);
        $startDateParam = (string) $request->input('start_date', '');
        $endDateParam = (string) $request->input('end_date', '');
        $dateParam = (string) $request->input('date', '');

        $start = null;
        $end = null;
        $periodLabel = '-';

        if ($startDateParam !== '' || $endDateParam !== '') {
            $start = $startDateParam !== '' ? Carbon::parse($startDateParam) : Carbon::parse($endDateParam);
            $end = $endDateParam !== '' ? Carbon::parse($endDateParam) : Carbon::parse($startDateParam);
            if ($end->lt($start)) {
                [$start, $end] = [$end, $start];
            }
            $periodLabel = $start->isSameDay($end)
                ? $start->translatedFormat('d F Y')
                : ($start->translatedFormat('d F Y') . ' s/d ' . $end->translatedFormat('d F Y'));
        } elseif ($dateParam !== '') {
            $start = Carbon::parse($dateParam)->startOfDay();
            $end = $start->copy()->endOfDay();
            $periodLabel = $start->translatedFormat('d F Y');
        } else {
            $start = Carbon::today()->startOfDay();
            $end = Carbon::today()->endOfDay();
            $periodLabel = $start->translatedFormat('d F Y');
        }

        $query = Attendance::query()
            ->with(['employee.type'])
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->whereNotNull('correction_reason')
            ->where('correction_reason', '!=', '')
            ->whereHas('employee', function ($q) {
                $q->whereDoesntHave('type', function ($qq) {
                    $qq->whereRaw('upper(name) = ?', ['KOMISIONER']);
                });
            });

        if ($employeeId > 0) {
            $query->where('employee_id', $employeeId);
        }

        $rows = $query
            ->orderBy('date')
            ->orderBy('employee_id')
            ->get();

        $editorIds = $rows->pluck('corrected_by_user_id')->filter()->unique()->values()->all();
        $editors = $editorIds
            ? User::whereIn('id', $editorIds)->get()->keyBy('id')
            : collect();

        $pdf = Pdf::loadView('reports.attendance_editing_pdf', [
            'periodLabel' => $periodLabel,
            'employee' => $employeeId > 0 ? Employee::find($employeeId) : null,
            'rows' => $rows,
            'editors' => $editors,
        ])->setPaper('a4', 'landscape');

        $suffix = $employeeId > 0 ? ('_' . (($rows->first()?->employee?->name) ?? 'pegawai')) : '_semua_pegawai';
        $fileName = 'laporan_editing_absensi' . $suffix . '.pdf';

        return $pdf->download($fileName);
    }

    public function attendanceIssuesPdf(Request $request)
    {
        $this->ensureAdmin();

        $employeeId = (int) $request->input('employee_id', 0);
        $startDateParam = (string) $request->input('start_date', '');
        $endDateParam = (string) $request->input('end_date', '');

        $start = null;
        $end = null;
        $periodLabel = '-';

        $start = $startDateParam !== '' ? Carbon::parse($startDateParam)->startOfDay() : Carbon::today()->startOfMonth();
        $end = $endDateParam !== '' ? Carbon::parse($endDateParam)->startOfDay() : $start->copy()->endOfMonth()->startOfDay();
        if ($end->lt($start)) {
            [$start, $end] = [$end, $start];
        }
        $periodLabel = $start->isSameDay($end)
            ? $start->translatedFormat('d F Y')
            : ($start->translatedFormat('d F Y') . ' s/d ' . $end->translatedFormat('d F Y'));

        $employeesQuery = Employee::query()
            ->whereHas('type', function ($q) {
                $q->whereRaw('upper(name) in (?, ?)', ['ASN', 'PPPK']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name');

        if ($employeeId > 0) {
            $employeesQuery->whereKey($employeeId);
        }

        $employees = $employeesQuery->get()->keyBy('id');
        $employeeIds = $employees->keys()->map(fn ($v) => (int) $v)->values()->all();

        if ($employeeIds === []) {
            $pdf = Pdf::loadView('reports.attendance_issues_pdf', [
                'periodLabel' => $periodLabel,
                'employee' => null,
                'summary' => collect(),
                'rows' => collect(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download('laporan_absensi_bermasalah.pdf');
        }

        $schedules = EmployeeSchedule::query()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->whereIn('employee_id', $employeeIds)
            ->where('status', '!=', 'off')
            ->get();

        $attendances = Attendance::query()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->whereIn('employee_id', $employeeIds)
            ->get()
            ->keyBy(fn (Attendance $a) => $a->employee_id . '|' . $a->date->toDateString());

        $leaveRequests = LeaveRequest::query()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->whereIn('status', ['pending', 'approved'])
            ->whereIn('employee_id', $employeeIds)
            ->with('type')
            ->get()
            ->keyBy(fn (LeaveRequest $l) => $l->employee_id . '|' . $l->date->toDateString());

        $dayNamesId = [
            1 => 'SENIN',
            2 => 'SELASA',
            3 => 'RABU',
            4 => 'KAMIS',
            5 => 'JUMAT',
            6 => 'SABTU',
            7 => 'MINGGU',
        ];

        $rows = collect();

        foreach ($schedules as $schedule) {
            $dateStr = $schedule->date instanceof Carbon ? $schedule->date->toDateString() : (string) $schedule->date;
            $key = $schedule->employee_id . '|' . $dateStr;

            $scheduleDate = Carbon::parse($dateStr);
            if (
                (bool) ($schedule->is_wfh ?? false) &&
                $scheduleDate->year === 2026 &&
                $scheduleDate->month === 4
            ) {
                continue;
            }

            if ($leaveRequests->has($key)) {
                continue;
            }

            $attendance = $attendances->get($key);
            $issue = null;
            $checkIn = $attendance?->check_in;
            $checkOut = $attendance?->check_out;

            $hasCorrectionReason = $attendance && trim((string) ($attendance->correction_reason ?? '')) !== '';
            $hasCorrectionStatus = $attendance && $attendance->correction_status !== null && trim((string) $attendance->correction_status) !== '';
            $hasCorrectionVerified = $attendance && (bool) ($attendance->correction_verified ?? false);
            $hasAnyCorrection = $hasCorrectionReason || $hasCorrectionStatus || $hasCorrectionVerified;

            if ($hasAnyCorrection && $checkIn !== null && $checkOut !== null) {
                continue;
            }

            if ($attendance === null || ($checkIn === null && $checkOut === null)) {
                $issue = 'ALPA';
            } elseif ($checkIn !== null && $checkOut === null) {
                $issue = 'HANYA ABSEN MASUK';
            } elseif ($checkIn === null && $checkOut !== null) {
                $issue = 'HANYA ABSEN KELUAR';
            }

            if ($issue === null) {
                continue;
            }

            $emp = $employees->get($schedule->employee_id);
            if (! $emp) {
                continue;
            }

            $date = Carbon::parse($dateStr);
            $dayName = $dayNamesId[$date->dayOfWeekIso] ?? strtoupper($date->translatedFormat('l'));

            $method = strtoupper((string) ($attendance?->method ?? '-'));
            if ($method === 'MOBILE') $method = 'Mobile';
            elseif ($method === 'FINGERPRINT') $method = 'Fingerprint';
            elseif ($method === 'MANUAL') $method = 'Manual';

            $rows->push([
                'employee_id' => $emp->id,
                'employee_name' => $emp->name,
                'position' => (string) ($emp->position ?? ''),
                'date' => $dateStr,
                'day_name' => $dayName,
                'issue' => $issue,
                'check_in' => $checkIn ? $checkIn->format('H:i') : '-',
                'check_out' => $checkOut ? $checkOut->format('H:i') : '-',
                'method' => $method,
                'notes' => $attendance?->admin_notes ?: ($attendance?->notes && !str_contains($attendance->notes, '/') ? $attendance->notes : ''),
            ]);
        }

        $summary = $rows
            ->groupBy('employee_id')
            ->map(function ($items) {
                $first = $items->first();
                $counts = $items->groupBy('issue')->map(fn ($v) => $v->count());
                return [
                    'employee_id' => $first['employee_id'],
                    'employee_name' => $first['employee_name'],
                    'position' => $first['position'],
                    'total' => $items->count(),
                    'alpa' => (int) ($counts['ALPA'] ?? 0),
                    'only_in' => (int) ($counts['HANYA ABSEN MASUK'] ?? 0),
                    'only_out' => (int) ($counts['HANYA ABSEN KELUAR'] ?? 0),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $employee = $employeeId > 0 ? Employee::find($employeeId) : null;

        $pdf = Pdf::loadView('reports.attendance_issues_pdf', [
            'periodLabel' => $periodLabel,
            'employee' => $employee,
            'summary' => $summary,
            'rows' => $rows->sortBy(['date', 'employee_name'])->values(),
        ])->setPaper('a4', 'landscape');

        $suffix = $employee ? ('_' . $employee->name) : '_semua_pegawai';
        $fileName = 'laporan_absensi_bermasalah' . $suffix . '.pdf';

        return $pdf->download($fileName);
    }

    public function wfhDailyPdf(Request $request)
    {
        $this->ensureAdmin();
        $date = $request->input('date', Carbon::today()->toDateString());
        $prevDate = Carbon::parse($date)->subDay()->toDateString();
        $nextDate = Carbon::parse($date)->addDay()->toDateString();
        
        // Ambil ID pegawai yang memiliki jadwal WFH ATAU melakukan absen via mobile pada hari tersebut
        $wfhScheduleIds = EmployeeSchedule::where('date', $date)
            ->where('is_wfh', true)
            ->pluck('employee_id')
            ->toArray();
            
        $mobileAttendanceIds = Attendance::where('date', $date)
            ->where('method', 'mobile')
            ->pluck('employee_id')
            ->toArray();
            
        $allWfhIds = array_unique(array_merge($wfhScheduleIds, $mobileAttendanceIds));
            
        $employees = Employee::whereIn('id', $allWfhIds)
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();
        $attendances = Attendance::where('date', $date)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');
        $attendancesPrev = Attendance::where('date', $prevDate)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');
        $attendancesNext = Attendance::where('date', $nextDate)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');

        $scheduleToday = EmployeeSchedule::with('shift')
            ->where('date', $date)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');
        $schedulePrev = EmployeeSchedule::with('shift')
            ->where('date', $prevDate)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');

        $leaves = LeaveRequest::where('date', $date)
            ->where('status', 'approved')
            ->whereIn('employee_id', $allWfhIds)
            ->with('type')
            ->get()
            ->keyBy('employee_id');

        $mapLeaveStatus = function (LeaveRequest $leave): string {
            $leaveName = strtoupper($leave->type?->name ?? '');

            if (str_contains($leaveName, 'SAKIT')) {
                return 'SAKIT';
            }
            if (str_contains($leaveName, 'LUPA ABSEN MASUK')) {
                return 'TIDAK ABSEN MASUK';
            }
            if (str_contains($leaveName, 'LUPA ABSEN PULANG')) {
                return 'TIDAK ABSEN PULANG';
            }
            if (str_contains($leaveName, 'MASUK TERLAMBAT')) {
                return 'IZIN MASUK TERLAMBAT';
            }
            if (str_contains($leaveName, 'PULANG CEPAT')) {
                return 'PULANG CEPAT';
            }
            if (str_contains($leaveName, 'IZIN')) {
                return 'IZIN';
            }
            if (str_contains($leaveName, 'CUTI')) {
                return 'CUTI';
            }
            if (str_contains($leaveName, 'TANPA')) {
                return 'TANPA KETERANGAN';
            }
            if (str_contains($leaveName, 'DINAS')) {
                return 'DL';
            }

            return $leaveName !== '' ? $leaveName : 'IZIN';
        };
            
        $data = $employees->map(function ($emp) use ($date, $attendances, $attendancesPrev, $attendancesNext, $scheduleToday, $schedulePrev, $leaves, $mapLeaveStatus) {
            $att = $attendances->get($emp->id);
            $attPrev = $attendancesPrev->get($emp->id);
            $attNext = $attendancesNext->get($emp->id);
            $leave = $leaves->get($emp->id);

            $isIos = (bool) ($emp->is_ios_user ?? false);
            $checkIn = null;
            $checkOut = null;

            $status = 'absent';
            if ($leave) {
                $status = $mapLeaveStatus($leave);
            } elseif (! $att) {
                $status = 'absent';
            } else {
                $crossToday = $this->shiftCrossesMidnight($scheduleToday->get($emp->id));
                $crossPrev = $this->shiftCrossesMidnight($schedulePrev->get($emp->id));
                [$checkIn, $checkOut] = $this->resolveOvernightCheckTimes($emp, $attPrev, $att, $attNext, $crossToday, $crossPrev);

                if ($isIos) {
                    $reasonText = strtolower((string) ($att->correction_reason ?? ''));
                    $notesText = strtolower((string) (($att->admin_notes ?: ($att->notes && !str_contains($att->notes, '/') ? $att->notes : '')) ?? ''));

                    $verifManual = str_contains($reasonText, 'verifikasi') && str_contains($reasonText, 'manual');
                    if (! $verifManual) {
                        $verifManual = str_contains($notesText, 'verifikasi') && str_contains($notesText, 'manual');
                    }

                    if ($verifManual) {
                        $noZoomIn = (str_contains($notesText, 'zoom masuk') && (str_contains($notesText, 'tidak') || str_contains($notesText, 'tdk') || str_contains($notesText, 'gak') || str_contains($notesText, 'nggak') || str_contains($notesText, 'tidak ikut')));
                        $noZoomOut = (str_contains($notesText, 'zoom pulang') && (str_contains($notesText, 'tidak') || str_contains($notesText, 'tdk') || str_contains($notesText, 'gak') || str_contains($notesText, 'nggak') || str_contains($notesText, 'tidak ikut')));

                        if ($noZoomIn) {
                            $checkIn = null;
                        }
                        if ($noZoomOut) {
                            $checkOut = null;
                        }
                    }
                }

                if ($checkIn && ! $checkOut) {
                    $status = 'TIDAK ABSEN PULANG';
                } elseif (! $checkIn && $checkOut) {
                    $status = 'TIDAK ABSEN MASUK';
                } elseif (! $checkIn && ! $checkOut) {
                    $status = 'absent';
                } else {
                    if (($att->method ?? null) === 'mobile') {
                        $shift = $scheduleToday->get($emp->id)?->shift;
                        if ($shift) {
                            $shiftInTime = Carbon::parse($date . ' ' . $shift->check_in_time);
                            $shiftOutTime = Carbon::parse($date . ' ' . $shift->check_out_time);
                            if ($shiftOutTime->lte($shiftInTime)) {
                                $shiftOutTime->addDay();
                            }

                            $inAt = Carbon::parse($date . ' ' . $checkIn->format('H:i:s'));
                            $outAt = Carbon::parse($date . ' ' . $checkOut->format('H:i:s'));
                            if ($outAt->lte($inAt)) {
                                $outAt->addDay();
                            }

                            $scheduledSeconds = $shiftOutTime->getTimestamp() - $shiftInTime->getTimestamp();
                            $scheduledMinutes = max(0, $scheduledSeconds > 0 ? intdiv($scheduledSeconds, 60) : 0);

                            $workSeconds = $outAt->getTimestamp() - $inAt->getTimestamp();
                            $workMinutes = max(0, $workSeconds > 0 ? intdiv($workSeconds, 60) : 0);

                            $rawLateMinutes = max(0, $scheduledMinutes - $workMinutes);

                            $cutoffAt = Carbon::parse($date . ' ' . self::WFH_CUTOFF_TIME);
                            if ($inAt->gt($cutoffAt)) {
                                $status = 'TL-3';
                            } elseif ($rawLateMinutes > 0) {
                                $status = $rawLateMinutes <= 30 ? 'TL-1' : 'TL-2';
                            } else {
                                $status = 'present';
                            }
                        } else {
                            $status = $att->status ?? 'present';
                        }
                    } else {
                        $status = $att->status ?? 'present';
                    }
                }
            }

            $freeText = $att?->admin_notes ?: ($att?->notes && !str_contains($att->notes, '/') ? $att->notes : null);
            $reason = $att?->correction_reason;

            $notesLines = [];
            if ($isIos) {
                $notesLines[] = 'Pengguna IOS';
            }
            if (is_string($reason)) {
                $reason = trim($reason);
                if ($reason !== '') {
                    $notesLines[] = 'Alasan Koreksi: ' . $reason;
                }
            }
            if (is_string($freeText)) {
                $freeText = trim($freeText);
                if ($freeText !== '' && $freeText !== '-') {
                    $notesLines[] = $isIos ? ('Keterangan IOS: ' . $freeText) : $freeText;
                }
            }

            $notesLines = array_values(array_unique(array_map(fn ($v) => trim((string) $v), $notesLines)));

            return [
                'name' => $emp->name,
                'check_in' => $checkIn?->format('H:i'),
                'check_out' => $checkOut?->format('H:i'),
                'photo_in' => (is_string($att?->notes) && str_contains($att->notes, '/')) ? $att->notes : null,
                'photo_out' => $att?->selfie_path_out,
                'status' => $status,
                'notes_lines' => $notesLines,
                'is_ios' => $isIos,
            ];
        });

        $pdf = Pdf::loadView('reports.wfh_daily_pdf', [
            'date' => $date,
            'data' => $data,
        ])->setPaper([0, 0, 612, 936], 'portrait');

        return $pdf->download('rekap_wfh_harian_' . $date . '.pdf');
    }

    public function wfhMonthlyPdf(Request $request)
    {
        $this->ensureAdmin();
        $month = $request->input('month', Carbon::today()->format('Y-m'));
        [$year, $m] = explode('-', $month);
        
        $start = Carbon::create($year, $m, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        
        $employees = Employee::query()
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();
        
        $data = $employees->map(function($emp) use ($start, $end) {
            // Semua jadwal di bulan tersebut
            $schedules = EmployeeSchedule::where('employee_id', $emp->id)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->get();
                
            // Semua absensi mobile di bulan tersebut
            $mobileAttendances = Attendance::where('employee_id', $emp->id)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->where('method', 'mobile')
                ->get()
                ->keyBy(fn($a) => $a->date->toDateString());
                
            $workdays = $schedules->where('status', 'workday');
            
            // WFH dianggap jika dijadwalkan WFH ATAU absen via mobile
            $wfhCount = 0;
            $wfhPresent = 0;
            
            foreach ($workdays as $sd) {
                $d = $sd->date->toDateString();
                $isScheduledWfh = $sd->is_wfh;
                $hasMobileAtt = isset($mobileAttendances[$d]);
                
                if ($isScheduledWfh || $hasMobileAtt) {
                    $wfhCount++;
                    if ($hasMobileAtt && $mobileAttendances[$d]->check_in) {
                        $wfhPresent++;
                    }
                }
            }
            
            // Jika tidak ada data WFH sama sekali untuk pegawai ini, kita bisa lewati atau tetap tampilkan 0
            return [
                'name' => $emp->name,
                'identifier' => $emp->nip ?: $emp->nik,
                'total_workdays' => $workdays->count(),
                'total_wfh_days' => $wfhCount,
                'wfh_present' => $wfhPresent,
                'wfh_absent' => max(0, $wfhCount - $wfhPresent),
                'obedience_rate' => $wfhCount > 0 ? ($wfhPresent / $wfhCount) * 100 : 100,
            ];
        })->filter(fn($row) => $row['total_wfh_days'] > 0)->values(); // Hanya tampilkan yang ada record WFH-nya

        $pdf = Pdf::loadView('reports.wfh_monthly_pdf', [
            'month' => $month,
            'data' => $data,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('rekap_wfh_bulanan_' . $month . '.pdf');
    }

    public function dailyRecapExcel(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $selfEmployeeId = null;
        if (! $user->isAdmin()) {
            if (! $user->isEmployee()) {
                abort(403);
            }

            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId) {
                abort(403);
            }
        }

        $date = $request->input('date', Carbon::today()->toDateString());
        $prevDate = Carbon::parse($date)->subDay()->toDateString();
        $nextDate = Carbon::parse($date)->addDay()->toDateString();
        
        $employeesQuery = Employee::query()
            ->with('type')
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->select(['id', 'name', 'position', 'employee_type_id']);

        if ($selfEmployeeId) {
            $employeesQuery->whereKey($selfEmployeeId);
        }

        $employees = $employeesQuery->get();

        $attendances = Attendance::where('date', $date)
            ->when($selfEmployeeId, fn ($q) => $q->where('employee_id', $selfEmployeeId))
            ->get()
            ->keyBy('employee_id');
        $attendancesPrev = Attendance::where('date', $prevDate)
            ->when($selfEmployeeId, fn ($q) => $q->where('employee_id', $selfEmployeeId))
            ->get()
            ->keyBy('employee_id');
        $attendancesNext = Attendance::where('date', $nextDate)
            ->when($selfEmployeeId, fn ($q) => $q->where('employee_id', $selfEmployeeId))
            ->get()
            ->keyBy('employee_id');

        $scheduleToday = EmployeeSchedule::with('shift')
            ->where('date', $date)
            ->when($selfEmployeeId, fn ($q) => $q->where('employee_id', $selfEmployeeId))
            ->get()
            ->keyBy('employee_id');
        $schedulePrev = EmployeeSchedule::with('shift')
            ->where('date', $prevDate)
            ->when($selfEmployeeId, fn ($q) => $q->where('employee_id', $selfEmployeeId))
            ->get()
            ->keyBy('employee_id');

        $rows = $employees->map(function ($emp) use ($attendances, $attendancesPrev, $attendancesNext, $scheduleToday, $schedulePrev) {
            $att = $attendances->get($emp->id);
            $attPrev = $attendancesPrev->get($emp->id);
            $attNext = $attendancesNext->get($emp->id);

            $crossToday = $this->shiftCrossesMidnight($scheduleToday->get($emp->id));
            $crossPrev = $this->shiftCrossesMidnight($schedulePrev->get($emp->id));
            [$checkIn, $checkOut] = $this->resolveOvernightCheckTimes($emp, $attPrev, $att, $attNext, $crossToday, $crossPrev);

            $notes = $att?->admin_notes ?: ($att?->notes && !str_contains($att->notes, '/') ? $att->notes : '-');

            $isIos = false;
            if ($att) {
                if ($att->correction_reason === 'Absen Manual Pengguna IOS') {
                    $isIos = true;
                } elseif ($att->method === 'mobile' && str_contains(strtolower($att->admin_notes ?? ''), 'ios')) {
                    $isIos = true;
                }
            }

            if ($isIos) {
                $notes = trim((string) $notes);
                $notes = $notes !== '' && $notes !== '-' ? ($notes . "\n(Pengguna IOS)") : '(Pengguna IOS)';
            }

            if (! $att) {
                $status = 'ALPA';
            } elseif ($checkIn && ! $checkOut) {
                $status = 'TIDAK ABSEN PULANG';
            } elseif (! $checkIn && $checkOut) {
                $status = 'TIDAK ABSEN MASUK';
            } elseif (! $checkIn && ! $checkOut) {
                $status = 'ALPA';
            } else {
                $status = strtoupper((string) ($att->status ?? 'PRESENT'));
                if ($status === 'PRESENT') {
                    $status = 'HADIR';
                } elseif ($status === 'LATE') {
                    $status = 'TERLAMBAT';
                } elseif ($status === 'ABSENT') {
                    $status = 'ALPA';
                }
            }

            $method = strtoupper((string) ($att?->method ?? '-'));
            if ($method === 'MOBILE') {
                $method = 'Mobile';
            } elseif ($method === 'FINGERPRINT') {
                $method = 'Fingerprint';
            } elseif ($method === 'MANUAL') {
                $method = 'Manual';
            }

            return [
                'name' => $emp->name,
                'position' => $emp->position,
                'check_in' => $checkIn?->format('H:i') ?? '-',
                'check_out' => $checkOut?->format('H:i') ?? '-',
                'status' => $status,
                'method' => $method,
                'notes' => $notes,
            ];
        })->values()->all();

        $xlsxPath = $this->buildDailyRecapXlsx($date, $rows);
        $fileName = 'rekap_harian_' . $date . '.xlsx';

        return response()->streamDownload(function () use ($xlsxPath) {
            readfile($xlsxPath);
            @unlink($xlsxPath);
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function wfhDailyExcel(Request $request)
    {
        $this->ensureAdmin();
        $date = $request->input('date', Carbon::today()->toDateString());
        $prevDate = Carbon::parse($date)->subDay()->toDateString();
        $nextDate = Carbon::parse($date)->addDay()->toDateString();
        
        $wfhScheduleIds = EmployeeSchedule::where('date', $date)
            ->where('is_wfh', true)
            ->pluck('employee_id')
            ->toArray();
            
        $mobileAttendanceIds = Attendance::where('date', $date)
            ->where('method', 'mobile')
            ->pluck('employee_id')
            ->toArray();
            
        $allWfhIds = array_unique(array_merge($wfhScheduleIds, $mobileAttendanceIds));
            
        $employees = Employee::whereIn('id', $allWfhIds)
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();
        $attendances = Attendance::where('date', $date)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');
        $attendancesPrev = Attendance::where('date', $prevDate)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');
        $attendancesNext = Attendance::where('date', $nextDate)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');

        $scheduleToday = EmployeeSchedule::with('shift')
            ->where('date', $date)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');
        $schedulePrev = EmployeeSchedule::with('shift')
            ->where('date', $prevDate)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');

        $leaves = LeaveRequest::where('date', $date)
            ->where('status', 'approved')
            ->whereIn('employee_id', $allWfhIds)
            ->with('type')
            ->get()
            ->keyBy('employee_id');

        $mapLeaveStatus = function (LeaveRequest $leave): string {
            $leaveName = strtoupper($leave->type?->name ?? '');

            if (str_contains($leaveName, 'SAKIT')) {
                return 'SAKIT';
            }
            if (str_contains($leaveName, 'LUPA ABSEN MASUK')) {
                return 'TIDAK ABSEN MASUK';
            }
            if (str_contains($leaveName, 'LUPA ABSEN PULANG')) {
                return 'TIDAK ABSEN PULANG';
            }
            if (str_contains($leaveName, 'MASUK TERLAMBAT')) {
                return 'IZIN MASUK TERLAMBAT';
            }
            if (str_contains($leaveName, 'PULANG CEPAT')) {
                return 'PULANG CEPAT';
            }
            if (str_contains($leaveName, 'IZIN')) {
                return 'IZIN';
            }
            if (str_contains($leaveName, 'CUTI')) {
                return 'CUTI';
            }
            if (str_contains($leaveName, 'TANPA')) {
                return 'TANPA KETERANGAN';
            }
            if (str_contains($leaveName, 'DINAS')) {
                return 'DL';
            }

            return $leaveName !== '' ? $leaveName : 'IZIN';
        };
            
        $rows = $employees->map(function ($emp) use ($date, $attendances, $attendancesPrev, $attendancesNext, $scheduleToday, $schedulePrev, $leaves, $mapLeaveStatus) {
            $att = $attendances->get($emp->id);
            $attPrev = $attendancesPrev->get($emp->id);
            $attNext = $attendancesNext->get($emp->id);
            $leave = $leaves->get($emp->id);

            $isIos = (bool) ($emp->is_ios_user ?? false);

            $status = 'absent';
            if ($leave) {
                $status = $mapLeaveStatus($leave);
            } elseif (! $att) {
                $status = 'absent';
            } else {
                $crossToday = $this->shiftCrossesMidnight($scheduleToday->get($emp->id));
                $crossPrev = $this->shiftCrossesMidnight($schedulePrev->get($emp->id));
                [$checkIn, $checkOut] = $this->resolveOvernightCheckTimes($emp, $attPrev, $att, $attNext, $crossToday, $crossPrev);

                if ($isIos) {
                    $reasonText = strtolower((string) ($att->correction_reason ?? ''));
                    $notesText = strtolower((string) (($att->admin_notes ?: ($att->notes && !str_contains($att->notes, '/') ? $att->notes : '')) ?? ''));

                    $verifManual = str_contains($reasonText, 'verifikasi') && str_contains($reasonText, 'manual');
                    if (! $verifManual) {
                        $verifManual = str_contains($notesText, 'verifikasi') && str_contains($notesText, 'manual');
                    }

                    if ($verifManual) {
                        $noZoomIn = (str_contains($notesText, 'zoom masuk') && (str_contains($notesText, 'tidak') || str_contains($notesText, 'tdk') || str_contains($notesText, 'gak') || str_contains($notesText, 'nggak') || str_contains($notesText, 'tidak ikut')));
                        $noZoomOut = (str_contains($notesText, 'zoom pulang') && (str_contains($notesText, 'tidak') || str_contains($notesText, 'tdk') || str_contains($notesText, 'gak') || str_contains($notesText, 'nggak') || str_contains($notesText, 'tidak ikut')));

                        if ($noZoomIn) {
                            $checkIn = null;
                        }
                        if ($noZoomOut) {
                            $checkOut = null;
                        }
                    }
                }

                if ($checkIn && ! $checkOut) {
                    $status = 'TIDAK ABSEN PULANG';
                } elseif (! $checkIn && $checkOut) {
                    $status = 'TIDAK ABSEN MASUK';
                } elseif (! $checkIn && ! $checkOut) {
                    $status = 'absent';
                } else {
                    if (($att->method ?? null) === 'mobile') {
                        $shift = $scheduleToday->get($emp->id)?->shift;
                        if ($shift) {
                            $shiftInTime = Carbon::parse($date . ' ' . $shift->check_in_time);
                            $shiftOutTime = Carbon::parse($date . ' ' . $shift->check_out_time);
                            if ($shiftOutTime->lte($shiftInTime)) {
                                $shiftOutTime->addDay();
                            }

                            $inAt = Carbon::parse($date . ' ' . $checkIn->format('H:i:s'));
                            $outAt = Carbon::parse($date . ' ' . $checkOut->format('H:i:s'));
                            if ($outAt->lte($inAt)) {
                                $outAt->addDay();
                            }

                            $scheduledSeconds = $shiftOutTime->getTimestamp() - $shiftInTime->getTimestamp();
                            $scheduledMinutes = max(0, $scheduledSeconds > 0 ? intdiv($scheduledSeconds, 60) : 0);

                            $workSeconds = $outAt->getTimestamp() - $inAt->getTimestamp();
                            $workMinutes = max(0, $workSeconds > 0 ? intdiv($workSeconds, 60) : 0);

                            $rawLateMinutes = max(0, $scheduledMinutes - $workMinutes);

                            $cutoffAt = Carbon::parse($date . ' ' . self::WFH_CUTOFF_TIME);
                            if ($inAt->gt($cutoffAt)) {
                                $status = 'TL-3';
                            } elseif ($rawLateMinutes > 0) {
                                $status = $rawLateMinutes <= 30 ? 'TL-1' : 'TL-2';
                            } else {
                                $status = 'present';
                            }
                        } else {
                            $status = $att->status ?? 'present';
                        }
                    } else {
                        $status = $att->status ?? 'present';
                    }
                }
            }

            $freeText = $att?->admin_notes ?: ($att?->notes && !str_contains($att->notes, '/') ? $att->notes : null);
            $reason = $att?->correction_reason;

            $notesLines = [];
            if ($isIos) {
                $notesLines[] = 'Pengguna IOS';
            }
            if (is_string($reason)) {
                $reason = trim($reason);
                if ($reason !== '') {
                    $notesLines[] = 'Alasan Koreksi: ' . $reason;
                }
            }
            if (is_string($freeText)) {
                $freeText = trim($freeText);
                if ($freeText !== '' && $freeText !== '-') {
                    $notesLines[] = $isIos ? ('Keterangan IOS: ' . $freeText) : $freeText;
                }
            }

            $notesLines = array_values(array_unique(array_map(fn ($v) => trim((string) $v), $notesLines)));

            return [
                'name' => $emp->name,
                'check_in' => $checkIn?->format('H:i'),
                'check_out' => $checkOut?->format('H:i'),
                'photo_in' => (is_string($att?->notes) && str_contains($att->notes, '/')) ? $att->notes : null,
                'photo_out' => $att?->selfie_path_out,
                'status' => $status,
                'notes_lines' => $notesLines,
            ];
        })->values()->all();

        $xlsxPath = $this->buildWfhDailyXlsx($date, $rows);
        $fileName = 'rekap_wfh_harian_' . $date . '.xlsx';

        return response()->streamDownload(function () use ($xlsxPath) {
            readfile($xlsxPath);
            @unlink($xlsxPath);
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function buildDailyRecapXlsx(string $date, array $rows): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'daily_recap_');
        $xlsxPath = $tmp . '.xlsx';
        @unlink($tmp);

        $zip = new \ZipArchive();
        $ok = $zip->open($xlsxPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        if ($ok !== true) {
            throw new \RuntimeException('Gagal membuat file Excel.');
        }

        $escape = function (string $value): string {
            return htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
        };

        $sheetName = 'Rekap Harian';
        $headers = ['NO', 'NAMA PEGAWAI', 'JABATAN', 'MASUK', 'PULANG', 'STATUS', 'METODE', 'KETERANGAN'];

        $title1 = 'REKAP ABSENSI HARIAN PEGAWAI';
        $title2 = 'BAWASLU KABUPATEN MAJALENGKA';
        $title3 = 'Tanggal: ' . Carbon::parse($date)->translatedFormat('d F Y');

        $startHeaderRow = 5;
        $startDataRow = 6;
        $lastRow = $startDataRow + max(0, count($rows) - 1);

        $colsXml = implode('', [
            '<col min="1" max="1" width="5" customWidth="1"/>',
            '<col min="2" max="2" width="28" customWidth="1"/>',
            '<col min="3" max="3" width="25" customWidth="1"/>',
            '<col min="4" max="4" width="10" customWidth="1"/>',
            '<col min="5" max="5" width="10" customWidth="1"/>',
            '<col min="6" max="6" width="14" customWidth="1"/>',
            '<col min="7" max="7" width="14" customWidth="1"/>',
            '<col min="8" max="8" width="50" customWidth="1"/>',
        ]);

        $cellInline = function (string $ref, string $text, int $styleIndex): string {
            $t = htmlspecialchars($text, ENT_XML1 | ENT_COMPAT, 'UTF-8');
            return '<c r="' . $ref . '" t="inlineStr" s="' . $styleIndex . '"><is><t xml:space="preserve">' . $t . '</t></is></c>';
        };

        $cellNumber = function (string $ref, int $value, int $styleIndex): string {
            return '<c r="' . $ref . '" t="n" s="' . $styleIndex . '"><v>' . $value . '</v></c>';
        };

        $rowXml = [];
        $rowXml[] = '<row r="1" ht="20" customHeight="1">' . $cellInline('A1', $title1, 1) . '</row>';
        $rowXml[] = '<row r="2" ht="18" customHeight="1">' . $cellInline('A2', $title2, 2) . '</row>';
        $rowXml[] = '<row r="3" ht="18" customHeight="1">' . $cellInline('A3', $title3, 2) . '</row>';
        $rowXml[] = '<row r="4" ht="10" customHeight="1"></row>';

        $headerCells = [];
        foreach ($headers as $i => $h) {
            $col = chr(ord('A') + $i);
            $headerCells[] = $cellInline($col . $startHeaderRow, $h, 3);
        }
        $rowXml[] = '<row r="' . $startHeaderRow . '" ht="18" customHeight="1">' . implode('', $headerCells) . '</row>';

        foreach ($rows as $idx => $row) {
            $excelRow = $startDataRow + $idx;
            $r = [];

            $r[] = $cellNumber('A' . $excelRow, $idx + 1, 6);
            $r[] = $cellInline('B' . $excelRow, (string) ($row['name'] ?? ''), 4);
            $r[] = $cellInline('C' . $excelRow, (string) ($row['position'] ?? ''), 4);
            $r[] = $cellInline('D' . $excelRow, (string) ($row['check_in'] ?? '-'), 5);
            $r[] = $cellInline('E' . $excelRow, (string) ($row['check_out'] ?? '-'), 5);
            $r[] = $cellInline('F' . $excelRow, (string) ($row['status'] ?? '-'), 5);
            $r[] = $cellInline('G' . $excelRow, (string) ($row['method'] ?? '-'), 5);
            $r[] = $cellInline('H' . $excelRow, (string) ($row['notes'] ?? '-'), 4);

            $rowXml[] = '<row r="' . $excelRow . '" ht="24" customHeight="1">' . implode('', $r) . '</row>';
        }

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<dimension ref="A1:H' . max(5, $lastRow) . '"/>'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>'
            . '<cols>' . $colsXml . '</cols>'
            . '<sheetData>' . implode('', $rowXml) . '</sheetData>'
            . '<mergeCells count="3">'
            . '<mergeCell ref="A1:H1"/>'
            . '<mergeCell ref="A2:H2"/>'
            . '<mergeCell ref="A3:H3"/>'
            . '</mergeCells>'
            . '</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="3">'
            . '<font><sz val="10"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="12"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="10"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF2F2F2"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"/><right style="thin"/><top style="thin"/><bottom style="thin"/><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="7">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="top" wrapText="1"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';

        $contentTypesXml = implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">',
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>',
            '<Default Extension="xml" ContentType="application/xml"/>',
            '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>',
            '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>',
            '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>',
            '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>',
            '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>',
            '</Types>',
        ]);

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="' . $escape($sheetName) . '" sheetId="1" r:id="rId1"/>'
            . '</sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $coreXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" '
            . 'xmlns:dc="http://purl.org/dc/elements/1.1/" '
            . 'xmlns:dcterms="http://purl.org/dc/terms/" '
            . 'xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:title>' . $escape($title1) . '</dc:title>'
            . '<dc:creator>Absensi</dc:creator>'
            . '<cp:lastModifiedBy>Absensi</cp:lastModifiedBy>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . $escape(Carbon::now()->toIso8601String()) . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $escape(Carbon::now()->toIso8601String()) . '</dcterms:modified>'
            . '</cp:coreProperties>';

        $appXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" '
            . 'xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
            . '<Application>Absensi</Application>'
            . '</Properties>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('docProps/core.xml', $coreXml);
        $zip->addFromString('docProps/app.xml', $appXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        $zip->close();

        return $xlsxPath;
    }

    private function buildWfhDailyXlsx(string $date, array $rows): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'wfh_daily_');
        $xlsxPath = $tmp . '.xlsx';
        @unlink($tmp);

        $publicDisk = Storage::disk('public');
        $resolvePublicPath = function (?string $relativePath) use ($publicDisk): ?string {
            if (! $relativePath) {
                return null;
            }
            try {
                $fullPath = $publicDisk->path($relativePath);
            } catch (\Throwable $e) {
                return null;
            }
            return is_file($fullPath) ? $fullPath : null;
        };

        $images = [];
        foreach ($rows as $i => $row) {
            $inPath = $resolvePublicPath($row['photo_in'] ?? null);
            $outPath = $resolvePublicPath($row['photo_out'] ?? null);

            $images[] = [
                'rowIndex' => $i,
                'kind' => 'in',
                'path' => $inPath,
            ];
            $images[] = [
                'rowIndex' => $i,
                'kind' => 'out',
                'path' => $outPath,
            ];
        }

        $images = array_values(array_filter($images, function (array $img) {
            if (! isset($img['path']) || ! is_string($img['path']) || $img['path'] === '') {
                return false;
            }
            $ext = strtolower(pathinfo($img['path'], PATHINFO_EXTENSION));
            return in_array($ext, ['jpg', 'jpeg', 'png', 'gif'], true);
        }));

        $zip = new \ZipArchive();
        $ok = $zip->open($xlsxPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        if ($ok !== true) {
            throw new \RuntimeException('Gagal membuat file Excel.');
        }

        $escape = function (string $value): string {
            return htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
        };

        $sheetName = 'WFH Harian';
        $headers = ['NO', 'NAMA PEGAWAI', 'JAM MASUK', 'JAM PULANG', 'FOTO MASUK', 'FOTO PULANG', 'STATUS KEHADIRAN', 'KETERANGAN'];

        $title1 = 'REKAP PRESENSI WFH HARIAN';
        $title2 = 'BAWASLU KABUPATEN MAJALENGKA';
        $title3 = 'Tanggal: ' . Carbon::parse($date)->translatedFormat('d F Y');

        $startHeaderRow = 5;
        $startDataRow = 6;
        $lastRow = $startDataRow + max(0, count($rows) - 1);

        $colsXml = implode('', [
            '<col min="1" max="1" width="5" customWidth="1"/>',
            '<col min="2" max="2" width="30" customWidth="1"/>',
            '<col min="3" max="3" width="10" customWidth="1"/>',
            '<col min="4" max="4" width="10" customWidth="1"/>',
            '<col min="5" max="5" width="12" customWidth="1"/>',
            '<col min="6" max="6" width="12" customWidth="1"/>',
            '<col min="7" max="7" width="18" customWidth="1"/>',
            '<col min="8" max="8" width="55" customWidth="1"/>',
        ]);

        $cellInline = function (string $ref, string $text, int $styleIndex): string {
            $t = htmlspecialchars($text, ENT_XML1 | ENT_COMPAT, 'UTF-8');
            return '<c r="' . $ref . '" t="inlineStr" s="' . $styleIndex . '"><is><t xml:space="preserve">' . $t . '</t></is></c>';
        };

        $cellNumber = function (string $ref, int $value, int $styleIndex): string {
            return '<c r="' . $ref . '" t="n" s="' . $styleIndex . '"><v>' . $value . '</v></c>';
        };

        $rowXml = [];
        $rowXml[] = '<row r="1" ht="20" customHeight="1">' . $cellInline('A1', $title1, 1) . '</row>';
        $rowXml[] = '<row r="2" ht="18" customHeight="1">' . $cellInline('A2', $title2, 2) . '</row>';
        $rowXml[] = '<row r="3" ht="18" customHeight="1">' . $cellInline('A3', $title3, 2) . '</row>';
        $rowXml[] = '<row r="4" ht="10" customHeight="1"></row>';

        $headerCells = [];
        foreach ($headers as $i => $h) {
            $col = chr(ord('A') + $i);
            $headerCells[] = $cellInline($col . $startHeaderRow, $h, 3);
        }
        $rowXml[] = '<row r="' . $startHeaderRow . '" ht="18" customHeight="1">' . implode('', $headerCells) . '</row>';

        foreach ($rows as $idx => $row) {
            $excelRow = $startDataRow + $idx;
            $r = [];

            $r[] = $cellNumber('A' . $excelRow, $idx + 1, 5);
            $r[] = $cellInline('B' . $excelRow, (string) ($row['name'] ?? ''), 4);
            $r[] = $cellInline('C' . $excelRow, (string) ($row['check_in'] ?? '-'), 5);
            $r[] = $cellInline('D' . $excelRow, (string) ($row['check_out'] ?? '-'), 5);

            $r[] = $cellInline('E' . $excelRow, ($row['photo_in'] ?? null) ? '' : '-', 5);
            $r[] = $cellInline('F' . $excelRow, ($row['photo_out'] ?? null) ? '' : '-', 5);

            $status = strtoupper((string) ($row['status'] ?? ''));
            if ($status === 'PRESENT') {
                $status = 'HADIR';
            } elseif ($status === 'LATE') {
                $status = 'TERLAMBAT';
            } elseif ($status === 'ABSENT') {
                $status = 'ALPA';
            }

            $r[] = $cellInline('G' . $excelRow, $status !== '' ? $status : '-', 5);

            $notesLines = $row['notes_lines'] ?? [];
            $notesText = '-';
            if (is_array($notesLines) && count($notesLines) > 0) {
                $notesText = implode("\n", array_map(fn ($v) => (string) $v, $notesLines));
            }
            $r[] = $cellInline('H' . $excelRow, $notesText, 4);

            $rowXml[] = '<row r="' . $excelRow . '" ht="45" customHeight="1">' . implode('', $r) . '</row>';
        }

        $hasImages = count($images) > 0;
        $drawingRid = $hasImages ? '<drawing r:id="rId1"/>' : '';

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<dimension ref="A1:H' . max(5, $lastRow) . '"/>'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>'
            . '<cols>' . $colsXml . '</cols>'
            . '<sheetData>' . implode('', $rowXml) . '</sheetData>'
            . '<mergeCells count="3">'
            . '<mergeCell ref="A1:H1"/>'
            . '<mergeCell ref="A2:H2"/>'
            . '<mergeCell ref="A3:H3"/>'
            . '</mergeCells>'
            . $drawingRid
            . '</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="3">'
            . '<font><sz val="9"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="12"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="9"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF2F2F2"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"/><right style="thin"/><top style="thin"/><bottom style="thin"/><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="6">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';

        $contentTypes = [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">',
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>',
            '<Default Extension="xml" ContentType="application/xml"/>',
            '<Default Extension="png" ContentType="image/png"/>',
            '<Default Extension="jpg" ContentType="image/jpeg"/>',
            '<Default Extension="jpeg" ContentType="image/jpeg"/>',
            '<Default Extension="gif" ContentType="image/gif"/>',
            '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>',
            '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>',
            '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>',
            '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>',
            '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>',
        ];
        if ($hasImages) {
            $contentTypes[] = '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>';
        }
        $contentTypes[] = '</Types>';
        $contentTypesXml = implode('', $contentTypes);

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="' . $escape($sheetName) . '" sheetId="1" r:id="rId1"/>'
            . '</sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $coreXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" '
            . 'xmlns:dc="http://purl.org/dc/elements/1.1/" '
            . 'xmlns:dcterms="http://purl.org/dc/terms/" '
            . 'xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:title>' . $escape($title1) . '</dc:title>'
            . '<dc:creator>Absensi</dc:creator>'
            . '<cp:lastModifiedBy>Absensi</cp:lastModifiedBy>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . $escape(Carbon::now()->toIso8601String()) . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $escape(Carbon::now()->toIso8601String()) . '</dcterms:modified>'
            . '</cp:coreProperties>';

        $appXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" '
            . 'xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
            . '<Application>Absensi</Application>'
            . '</Properties>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('docProps/core.xml', $coreXml);
        $zip->addFromString('docProps/app.xml', $appXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        if ($hasImages) {
            $sheetRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>'
                . '</Relationships>';
            $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels', $sheetRelsXml);

            $drawingRels = [];
            $drawingXmlParts = [];

            $drawingXmlParts[] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
            $drawingXmlParts[] = '<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" '
                . 'xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" '
                . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">';

            $emuPerPixel = 9525;
            $imgSizePx = 40;
            $cx = $imgSizePx * $emuPerPixel;
            $cy = $imgSizePx * $emuPerPixel;

            $imageCounter = 0;
            foreach ($images as $img) {
                $imageCounter++;
                $rid = 'rId' . $imageCounter;

                $filePath = $img['path'];
                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                $fileName = 'image' . $imageCounter . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
                $target = '../media/' . $fileName;

                $drawingRels[] = '<Relationship Id="' . $rid . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="' . $escape($target) . '"/>';
                $zip->addFile($filePath, 'xl/media/' . $fileName);

                $excelRow = $startDataRow + (int) $img['rowIndex'];
                $row0 = $excelRow - 1;
                $col0 = $img['kind'] === 'out' ? 5 : 4;

                $id = 1000 + $imageCounter;
                $name = ($img['kind'] === 'out' ? 'FotoPulang' : 'FotoMasuk') . '_' . $excelRow;

                $drawingXmlParts[] = '<xdr:oneCellAnchor>'
                    . '<xdr:from>'
                    . '<xdr:col>' . $col0 . '</xdr:col><xdr:colOff>95250</xdr:colOff>'
                    . '<xdr:row>' . $row0 . '</xdr:row><xdr:rowOff>95250</xdr:rowOff>'
                    . '</xdr:from>'
                    . '<xdr:ext cx="' . $cx . '" cy="' . $cy . '"/>'
                    . '<xdr:pic>'
                    . '<xdr:nvPicPr>'
                    . '<xdr:cNvPr id="' . $id . '" name="' . $escape($name) . '"/>'
                    . '<xdr:cNvPicPr/>'
                    . '</xdr:nvPicPr>'
                    . '<xdr:blipFill>'
                    . '<a:blip r:embed="' . $rid . '"/>'
                    . '<a:stretch><a:fillRect/></a:stretch>'
                    . '</xdr:blipFill>'
                    . '<xdr:spPr>'
                    . '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom>'
                    . '</xdr:spPr>'
                    . '</xdr:pic>'
                    . '<xdr:clientData/>'
                    . '</xdr:oneCellAnchor>';
            }

            $drawingXmlParts[] = '</xdr:wsDr>';

            $zip->addFromString('xl/drawings/drawing1.xml', implode('', $drawingXmlParts));
            $zip->addFromString('xl/drawings/_rels/drawing1.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . implode('', $drawingRels)
                . '</Relationships>');
        }

        $zip->close();

        return $xlsxPath;
    }

    public function wfhMonthlyExcel(Request $request)
    {
        $this->ensureAdmin();
        $month = $request->input('month', Carbon::today()->format('Y-m'));
        [$year, $m] = explode('-', $month);
        $start = Carbon::create($year, $m, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        
        $employees = Employee::query()
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();
        
        $callback = function() use ($month, $employees, $start, $end) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ["REKAP PRESENSI WFH BULANAN"]);
            fputcsv($file, ["BAWASLU KABUPATEN MAJALENGKA"]);
            fputcsv($file, ["Bulan:", $month]);
            fputcsv($file, []);
            fputcsv($file, ["NO", "NAMA PEGAWAI", "NIP/NIK", "TOTAL HARI KERJA", "TOTAL WFH", "HADIR (WFH)", "ALPA (WFH)", "KETAATAN (%)"]);
            
            foreach ($employees as $index => $emp) {
                $schedules = EmployeeSchedule::where('employee_id', $emp->id)
                    ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                    ->get();
                $mobileAttendances = Attendance::where('employee_id', $emp->id)
                    ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                    ->where('method', 'mobile')
                    ->get()
                    ->keyBy(fn($a) => $a->date->toDateString());

                $workdays = $schedules->where('status', 'workday');
                
                $wfhCount = 0;
                $wfhPresent = 0;
                
                foreach ($workdays as $sd) {
                    $d = $sd->date->toDateString();
                    $isScheduledWfh = $sd->is_wfh;
                    $hasMobileAtt = isset($mobileAttendances[$d]);
                    
                    if ($isScheduledWfh || $hasMobileAtt) {
                        $wfhCount++;
                        if ($hasMobileAtt && $mobileAttendances[$d]->check_in) {
                            $wfhPresent++;
                        }
                    }
                }
                
                if ($wfhCount === 0) continue;

                $rate = ($wfhPresent / $wfhCount) * 100;
                
                fputcsv($file, [
                    $index + 1,
                    $emp->name,
                    $emp->nip ?: $emp->nik,
                    $workdays->count(),
                    $wfhCount,
                    $wfhPresent,
                    $wfhCount - $wfhPresent,
                    number_format($rate, 1) . "%"
                ]);
            }
            fclose($file);
        };

        return response()->streamDownload($callback, 'rekap_wfh_bulanan_' . $month . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function mealAllowancePdf(Request $request)
    {
        $this->ensureAdmin();
        $month = $request->input('month', Carbon::today()->format('Y-m'));
        [$year, $m] = explode('-', $month);
        
        $start = Carbon::create($year, $m, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        
        $employees = Employee::with('type')
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();
        $mealAllowanceSettings = \App\Models\MealAllowanceSetting::all();
        
        $data = $employees->map(function($emp) use ($start, $end, $mealAllowanceSettings) {
            $attendances = Attendance::where('employee_id', $emp->id)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->whereNotNull('check_in')
                ->count();
                
            $empType = $emp->tipe_asn ?: ($emp->type?->name);
            $empGol = $emp->getNormalizedGolongan();
            
            $setting = $mealAllowanceSettings->filter(function($ms) use ($empType, $empGol) {
                return strtoupper($ms->tipe_asn) === strtoupper($empType) && strtoupper($ms->golongan) === strtoupper($empGol);
            })->first();
            
            $rate = $setting ? $setting->amount : 0;
            
            return [
                'name' => $emp->name,
                'type' => $empType,
                'golongan' => $empGol,
                'attendance_count' => $attendances,
                'rate' => $rate,
                'total_amount' => $attendances * $rate,
            ];
        })->filter(fn($row) => $row['total_amount'] > 0)->values();

        $pdf = Pdf::loadView('reports.meal_allowance_pdf', [
            'month' => $month,
            'data' => $data,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('rekap_uang_makan_' . $month . '.pdf');
    }

    private function ensureAdmin(): void
    {
        $user = auth()->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }
    }

    private function shiftCrossesMidnight(?EmployeeSchedule $schedule): bool
    {
        $shift = $schedule?->shift;
        $inTime = $shift?->check_in_time;
        $outTime = $shift?->check_out_time;

        if (! is_string($inTime) || ! is_string($outTime) || trim($inTime) === '' || trim($outTime) === '') {
            return false;
        }

        $in = Carbon::parse('2000-01-01 ' . $inTime);
        $out = Carbon::parse('2000-01-01 ' . $outTime);

        return $out->lessThanOrEqualTo($in);
    }

    private function resolveOvernightCheckTimes(
        Employee $employee,
        ?Attendance $prev,
        ?Attendance $today,
        ?Attendance $next,
        bool $crossToday,
        bool $crossPrev
    ): array {
        $checkIn = $today?->check_in;
        $checkOut = $today?->check_out;

        if ($checkIn && ! $checkOut && $next?->check_out && ! $next?->check_in) {
            $diffMinutes = $next->check_out->diffInMinutes($checkIn, false);
            if ($crossToday || $employee->isSecurity() || ($diffMinutes >= 0 && $diffMinutes <= 120)) {
                $checkOut = $next->check_out;
            }
        }

        if (! $checkIn && $checkOut && $prev?->check_in && ! $prev?->check_out) {
            $diffMinutes = $checkOut->diffInMinutes($prev->check_in, false);
            if ($crossPrev || $employee->isSecurity() || ($diffMinutes >= 0 && $diffMinutes <= 120)) {
                $checkOut = null;
            }
        }

        return [$checkIn, $checkOut];
    }

    private function resolveAttendanceEffectiveStatus(Employee $employee, array $day): string
    {
        $effectiveStatus = (string) ($day['status'] ?? '');
        if ($effectiveStatus === '' && ! empty($day['check_in'])) {
            if ($employee->isSecurity()) {
                return 'SECURITY_HADIR';
            }
            if ($employee->isPramubakti()) {
                return 'PRAMUBAKTI_HADIR';
            }
        }

        return $effectiveStatus;
    }

    private function formatSignerName(string $name): string
    {
        $name = trim($name);
        if ($name === '') {
            $name = '................................................';
        }

        return $name;
    }

    private function buildAttendanceDetailXlsx(Employee $employee, array $rows, int $year, int $month): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'attendance_detail_');
        $xlsxPath = $tmp . '.xlsx';
        @unlink($tmp);

        $zip = new \ZipArchive();
        $ok = $zip->open($xlsxPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        if ($ok !== true) {
            throw new \RuntimeException('Gagal membuat file Excel.');
        }

        $escape = function (string $value): string {
            return htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
        };

        $colLetter = function (int $index): string {
            $letters = '';
            while ($index > 0) {
                $mod = ($index - 1) % 26;
                $letters = chr(65 + $mod) . $letters;
                $index = (int) (($index - 1) / 26);
            }
            return $letters;
        };

        $cellInline = function (string $ref, string $text, int $styleIndex): string {
            $t = htmlspecialchars($text, ENT_XML1 | ENT_COMPAT, 'UTF-8');
            return '<c r="' . $ref . '" t="inlineStr" s="' . $styleIndex . '"><is><t xml:space="preserve">' . $t . '</t></is></c>';
        };

        $maxDays = 0;
        foreach ($rows as $chunk) {
            $maxDays = max($maxDays, count($chunk));
        }
        if ($maxDays < 1) {
            $maxDays = 1;
        }

        $lastColIndex = 2 + ($maxDays * 2);
        $lastCol = $colLetter($lastColIndex);

        $typeName = strtoupper((string) optional($employee->type)->name);
        $tipeAsn = strtoupper((string) ($employee->tipe_asn ?? ''));
        $titleLabel = 'PEGAWAI';
        if ($typeName === 'ASN') {
            $titleLabel = $tipeAsn === 'PPPK'
                ? 'PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA (PPPK)'
                : 'PEGAWAI NEGERI SIPIL (PNS)';
        }

        $title1 = 'DAFTAR HADIR ' . $titleLabel;
        $title2 = 'DI LINGKUNGAN SEKRETARIAT BAWASLU KABUPATEN MAJALENGKA';
        $title3 = 'BULAN ' . strtoupper(Carbon::create($year, $month, 1)->translatedFormat('F Y'));

        $statusDisplayMap = [
            'IZIN MASUK TERLAMBAT' => 'IZIN MASUK TERLAMBAT',
            'PULANG CEPAT' => 'IZIN PULANG CEPAT',
        ];
        $statusAsLabel = [
            'DL', 'SAKIT', 'IZIN', 'CUTI', 'TANPA KETERANGAN', 'ALPA',
            'IZIN MASUK TERLAMBAT', 'PULANG CEPAT', 'WFH', 'SECURITY_HADIR', 'PRAMUBAKTI_HADIR',
            'TL-1', 'TL-2', 'TL-3', 'TERLAMBAT',
        ];
        $statusStyleMap = [
            'DL' => 9,
            'SAKIT' => 10,
            'IZIN' => 11,
            'WFH' => 12,
            'CUTI' => 13,
            'PULANG CEPAT' => 14,
            'IZIN MASUK TERLAMBAT' => 15,
            'TIDAK ABSEN MASUK' => 16,
            'TIDAK ABSEN PULANG' => 17,
            'ALPA' => 18,
            'TANPA KETERANGAN' => 18,
            'LIBUR' => 19,
            'LIBUR WEEKEND' => 20,
            'SECURITY_HADIR' => 21,
            'PRAMUBAKTI_HADIR' => 22,
            'TL-1' => 38,
            'TL-2' => 38,
            'TL-3' => 38,
            'TERLAMBAT' => 38,
        ];

        $kepalaSekretariat = Employee::query()
            ->with('type')
            ->where('status', 'active')
            ->whereNotNull('position')
            ->whereRaw('upper(position) like ?', ['%KEPALA SEKRETARIAT%'])
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->first();
        $signerName = $this->formatSignerName((string) ($kepalaSekretariat?->name ?? ''));
        $signerNip = (string) ($kepalaSekretariat?->nip ?? '-');

        $mergedLabelStartCol = 'A';
        $mergedLabelEndCol = 'B';
        $valueStartCol = 'C';

        $addressLines = [
            'Jalan Letkol Abdul Gani No. 7 Majalengka',
            'Telp/Fax : 0233 (8292244)',
            'Laman : www.majalengkakab.bawaslu.go.id',
        ];

        $rowXml = [];
        $mergeCells = [];
        $currentRow = 1;

        $rowXml[] = '<row r="' . $currentRow . '" ht="24" customHeight="1">' . $cellInline('A' . $currentRow, $title1, 1) . '</row>';
        $mergeCells[] = '<mergeCell ref="A' . $currentRow . ':' . $lastCol . $currentRow . '"/>';
        $currentRow++;
        $rowXml[] = '<row r="' . $currentRow . '" ht="18" customHeight="1">' . $cellInline('A' . $currentRow, $title2, 2) . '</row>';
        $mergeCells[] = '<mergeCell ref="A' . $currentRow . ':' . $lastCol . $currentRow . '"/>';
        $currentRow++;
        $rowXml[] = '<row r="' . $currentRow . '" ht="18" customHeight="1">' . $cellInline('A' . $currentRow, $title3, 2) . '</row>';
        $mergeCells[] = '<mergeCell ref="A' . $currentRow . ':' . $lastCol . $currentRow . '"/>';
        $currentRow++;

        foreach ($addressLines as $line) {
            $rowXml[] = '<row r="' . $currentRow . '" ht="14" customHeight="1">'
                . $cellInline('A' . $currentRow, $line, 27)
                . '</row>';
            $mergeCells[] = '<mergeCell ref="A' . $currentRow . ':D' . $currentRow . '"/>';
            $currentRow++;
        }

        $rowXml[] = '<row r="' . $currentRow . '" ht="10" customHeight="1"></row>';
        $currentRow++;

        $infoRows = [
            ['NAMA', strtoupper((string) $employee->name)],
        ];
        if ($employee->isAsn()) {
            $infoRows[] = ['NIP PNS', (string) ($employee->nip ?? '-')];
            $infoRows[] = ['GOLONGAN', (string) ($employee->golongan ?? '-')];
        }
        $infoRows[] = ['JABATAN', strtoupper((string) $employee->position)];

        foreach ($infoRows as [$label, $value]) {
            $rowXml[] = '<row r="' . $currentRow . '" ht="16" customHeight="1">'
                . $cellInline($mergedLabelStartCol . $currentRow, $label, 3)
                . $cellInline($valueStartCol . $currentRow, ': ' . $value, 4)
                . '</row>';
            $mergeCells[] = '<mergeCell ref="' . $mergedLabelStartCol . $currentRow . ':' . $mergedLabelEndCol . $currentRow . '"/>';
            $mergeCells[] = '<mergeCell ref="' . $valueStartCol . $currentRow . ':' . $lastCol . $currentRow . '"/>';
            $currentRow++;
        }

        $rowXml[] = '<row r="' . $currentRow . '" ht="8" customHeight="1"></row>';
        $currentRow++;

        foreach ($rows as $chunk) {
            $chunkDays = count($chunk);
            $chunkLastColIndex = 2 + ($chunkDays * 2);
            $chunkLastCol = $colLetter($chunkLastColIndex);

            $dayMeta = [];
            foreach ($chunk as $idx => $day) {
                $effectiveStatus = $this->resolveAttendanceEffectiveStatus($employee, $day);
                $showStatus = $effectiveStatus !== '' && in_array($effectiveStatus, $statusAsLabel, true);
                $label = $statusDisplayMap[$effectiveStatus] ?? $effectiveStatus;
                if (str_contains($effectiveStatus, 'HADIR')) {
                    $label = 'HADIR';
                }
                $style = $statusStyleMap[$effectiveStatus] ?? 7;
                $dayMeta[$idx] = [
                    'effective_status' => $effectiveStatus,
                    'show_status' => $showStatus,
                    'label' => $label,
                    'style' => $style,
                ];
            }

            $rowTanggal = [];
            $rowTanggal[] = $cellInline('A' . $currentRow, 'TANGGAL', 5);
            $rowTanggal[] = $cellInline('B' . $currentRow, '', 5);
            $mergeCells[] = '<mergeCell ref="A' . $currentRow . ':B' . $currentRow . '"/>';
            foreach ($chunk as $idx => $day) {
                $dateColIndex = 3 + ($idx * 2);
                $parafColIndex = $dateColIndex + 1;
                $dateCol = $colLetter($dateColIndex);
                $parafCol = $colLetter($parafColIndex);
                $rowTanggal[] = $cellInline($dateCol . $currentRow, (string) $day['date'], $dayMeta[$idx]['style']);
                $rowTanggal[] = $cellInline($parafCol . $currentRow, 'PARAF', 6);
            }
            $rowXml[] = '<row r="' . $currentRow . '" ht="18" customHeight="1">' . implode('', $rowTanggal) . '</row>';
            $currentRow++;

            $rowHari = [];
            $rowHari[] = $cellInline('A' . $currentRow, 'HARI', 5);
            $rowHari[] = $cellInline('B' . $currentRow, '', 5);
            $mergeCells[] = '<mergeCell ref="A' . $currentRow . ':B' . $currentRow . '"/>';
            foreach ($chunk as $idx => $day) {
                $dateColIndex = 3 + ($idx * 2);
                $parafColIndex = $dateColIndex + 1;
                $dateCol = $colLetter($dateColIndex);
                $parafCol = $colLetter($parafColIndex);
                $rowHari[] = $cellInline($dateCol . $currentRow, (string) ($day['day_name'] ?? ''), 6);
                $rowHari[] = $cellInline($parafCol . $currentRow, '', 7);
            }
            $rowXml[] = '<row r="' . $currentRow . '" ht="16" customHeight="1">' . implode('', $rowHari) . '</row>';
            $currentRow++;

            $jamDatangRow = $currentRow;
            $jamPulangRow = $currentRow + 1;

            $rowDatang = [];
            $rowDatang[] = $cellInline('A' . $jamDatangRow, 'JAM DATANG', 5);
            $rowDatang[] = $cellInline('B' . $jamDatangRow, '', 5);
            $mergeCells[] = '<mergeCell ref="A' . $jamDatangRow . ':B' . $jamDatangRow . '"/>';
            foreach ($chunk as $idx => $day) {
                $dateColIndex = 3 + ($idx * 2);
                $parafColIndex = $dateColIndex + 1;
                $dateCol = $colLetter($dateColIndex);
                $parafCol = $colLetter($parafColIndex);
                if ($dayMeta[$idx]['show_status']) {
                    $rowDatang[] = $cellInline($dateCol . $jamDatangRow, (string) $dayMeta[$idx]['label'], $dayMeta[$idx]['style']);
                    $mergeCells[] = '<mergeCell ref="' . $dateCol . $jamDatangRow . ':' . $dateCol . $jamPulangRow . '"/>';
                } else {
                    $rowDatang[] = $cellInline($dateCol . $jamDatangRow, (string) ($day['check_in'] ?? ''), 7);
                }
                $rowDatang[] = $cellInline($parafCol . $jamDatangRow, '', 7);
            }
            $rowXml[] = '<row r="' . $jamDatangRow . '" ht="18" customHeight="1">' . implode('', $rowDatang) . '</row>';

            $rowPulang = [];
            $rowPulang[] = $cellInline('A' . $jamPulangRow, 'JAM PULANG', 5);
            $rowPulang[] = $cellInline('B' . $jamPulangRow, '', 5);
            $mergeCells[] = '<mergeCell ref="A' . $jamPulangRow . ':B' . $jamPulangRow . '"/>';
            foreach ($chunk as $idx => $day) {
                $dateColIndex = 3 + ($idx * 2);
                $parafColIndex = $dateColIndex + 1;
                $dateCol = $colLetter($dateColIndex);
                $parafCol = $colLetter($parafColIndex);
                if (! $dayMeta[$idx]['show_status']) {
                    $rowPulang[] = $cellInline($dateCol . $jamPulangRow, (string) ($day['check_out'] ?? ''), 7);
                }
                $rowPulang[] = $cellInline($parafCol . $jamPulangRow, '', 7);
            }
            $rowXml[] = '<row r="' . $jamPulangRow . '" ht="18" customHeight="1">' . implode('', $rowPulang) . '</row>';

            $currentRow += 2;
            $rowXml[] = '<row r="' . $currentRow . '" ht="8" customHeight="1"></row>';
            $currentRow++;
        }

        $rowXml[] = '<row r="' . $currentRow . '" ht="10" customHeight="1"></row>';
        $currentRow++;

        $sigStartColIndex = max(1, $lastColIndex - 3);
        $sigStartCol = $colLetter($sigStartColIndex);

        $legendPairs = [
            [['DL', 'Dinas Luar'], ['SAKIT', 'Sakit']],
            [['IZIN', 'Izin'], ['WFH', 'WFH']],
            [['CUTI', 'Cuti'], ['PULANG CEPAT', 'Izin Pulang Cepat']],
            [['IZIN MASUK TERLAMBAT', 'Izin Masuk Terlambat'], ['TL-1', 'TL-1 / TL-2 / TL-3']],
            [['TIDAK ABSEN MASUK', 'Tidak Absen Masuk'], ['TIDAK ABSEN PULANG', 'Tidak Absen Pulang']],
            [['ALPA', 'Alpa'], [null, '']],
        ];

        $legendStyleMap = [
            'DL' => 28,
            'SAKIT' => 29,
            'IZIN' => 30,
            'WFH' => 31,
            'CUTI' => 32,
            'PULANG CEPAT' => 33,
            'IZIN MASUK TERLAMBAT' => 34,
            'TIDAK ABSEN MASUK' => 35,
            'TIDAK ABSEN PULANG' => 36,
            'ALPA' => 37,
            'TL-1' => 39,
            'TL-2' => 39,
            'TL-3' => 39,
            'TERLAMBAT' => 39,
        ];

        $footerRows = 6;
        $legendLeftColorCol = 'A';
        $legendLeftLabelStartIndex = 2; // B
        $legendLeftLabelEndIndex = min(4, $sigStartColIndex - 1); // D

        $legendRightColorIndex = 5; // E
        $legendRightColorCol = $colLetter($legendRightColorIndex);
        $legendRightLabelStartIndex = 6; // F
        $legendRightLabelEndIndex = min(8, $sigStartColIndex - 1); // H

        for ($i = 0; $i < $footerRows; $i++) {
            $cells = [];

            if ($i < count($legendPairs) && $legendLeftLabelEndIndex >= $legendLeftLabelStartIndex) {
                [$leftKey, $leftLabel] = $legendPairs[$i][0];
                $leftStyle = $legendStyleMap[$leftKey] ?? 7;
                $cells[] = $cellInline($legendLeftColorCol . $currentRow, '', $leftStyle);
                $cells[] = $cellInline($colLetter($legendLeftLabelStartIndex) . $currentRow, $leftLabel, 4);
                if ($legendLeftLabelEndIndex > $legendLeftLabelStartIndex) {
                    $mergeCells[] = '<mergeCell ref="' . $colLetter($legendLeftLabelStartIndex) . $currentRow . ':' . $colLetter($legendLeftLabelEndIndex) . $currentRow . '"/>';
                }

                if ($legendRightLabelEndIndex >= $legendRightLabelStartIndex) {
                    [$rightKey, $rightLabel] = $legendPairs[$i][1];
                    if ($rightKey !== null && $rightKey !== '') {
                        $rightStyle = $legendStyleMap[$rightKey] ?? 7;
                        $cells[] = $cellInline($legendRightColorCol . $currentRow, '', $rightStyle);
                        $cells[] = $cellInline($colLetter($legendRightLabelStartIndex) . $currentRow, $rightLabel, 4);
                        if ($legendRightLabelEndIndex > $legendRightLabelStartIndex) {
                            $mergeCells[] = '<mergeCell ref="' . $colLetter($legendRightLabelStartIndex) . $currentRow . ':' . $colLetter($legendRightLabelEndIndex) . $currentRow . '"/>';
                        }
                    }
                }
            }

            if ($i === 0) {
                $cells[] = $cellInline($sigStartCol . $currentRow, 'Majalengka, ' . Carbon::now()->translatedFormat('d F Y'), 26);
                $mergeCells[] = '<mergeCell ref="' . $sigStartCol . $currentRow . ':' . $lastCol . $currentRow . '"/>';
            } elseif ($i === 1) {
                $cells[] = $cellInline($sigStartCol . $currentRow, 'Kepala Sekretariat', 26);
                $mergeCells[] = '<mergeCell ref="' . $sigStartCol . $currentRow . ':' . $lastCol . $currentRow . '"/>';
            } elseif ($i === 4) {
                $cells[] = $cellInline($sigStartCol . $currentRow, $signerName, 2);
                $mergeCells[] = '<mergeCell ref="' . $sigStartCol . $currentRow . ':' . $lastCol . $currentRow . '"/>';
            } elseif ($i === 5) {
                $cells[] = $cellInline($sigStartCol . $currentRow, 'NIP. ' . $signerNip, 26);
                $mergeCells[] = '<mergeCell ref="' . $sigStartCol . $currentRow . ':' . $lastCol . $currentRow . '"/>';
            }

            $rowHeight = ($i === 2 || $i === 3) ? 28 : 16;
            $rowXml[] = '<row r="' . $currentRow . '" ht="' . $rowHeight . '" customHeight="1">' . implode('', $cells) . '</row>';
            $currentRow++;
        }

        $lastRow = $currentRow - 1;

        $colsXml = '<col min="1" max="1" width="3" customWidth="1"/>';
        $colsXml .= '<col min="2" max="2" width="13" customWidth="1"/>';
        for ($i = 0; $i < $maxDays; $i++) {
            $dateColIndex = 3 + ($i * 2);
            $parafColIndex = $dateColIndex + 1;
            $colsXml .= '<col min="' . $dateColIndex . '" max="' . $dateColIndex . '" width="6.5" customWidth="1"/>';
            $colsXml .= '<col min="' . $parafColIndex . '" max="' . $parafColIndex . '" width="5.5" customWidth="1"/>';
        }

        $logoPath = public_path('assets/logo/logo-bawaslu.png');
        if (! file_exists($logoPath)) {
            $logoPath = base_path('../logo bawaslu majalengka.png');
        }
        $logoBytes = '';
        $hasLogo = false;
        if (file_exists($logoPath)) {
            $bytes = @file_get_contents($logoPath);
            if (is_string($bytes) && $bytes !== '') {
                $logoBytes = $bytes;
                $hasLogo = true;
            }
        }

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<dimension ref="A1:' . $lastCol . $lastRow . '"/>'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>'
            . '<cols>' . $colsXml . '</cols>'
            . '<sheetData>' . implode('', $rowXml) . '</sheetData>'
            . '<mergeCells count="' . count($mergeCells) . '">' . implode('', $mergeCells) . '</mergeCells>'
            . ($hasLogo ? '<drawing r:id="rId1"/>' : '')
            . '</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="5">'
            . '<font><sz val="10"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="12"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="10"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><sz val="8"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '</fonts>'
            . '<fills count="18">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF2F2F2"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFFF00"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF008000"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFADD8E6"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF00008B"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFA500"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFC0CB"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF800080"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF000000"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF808080"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFF0000"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE0E0E0"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF2F2F2"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0D6EFD"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF6F42C1"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFF8C00"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"/><right style="thin"/><top style="thin"/><bottom style="thin"/><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="40">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="6" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="7" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="8" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="9" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="10" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="11" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="12" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="13" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="14" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="15" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="16" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="3" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="4" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="6" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="7" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="8" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="9" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="10" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="11" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="12" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="17" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="17" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';

        $drawingXml = '';
        $drawingRelsXml = '';
        $sheetRelsXml = '';

        if ($hasLogo) {
            $drawingXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" '
                . 'xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" '
                . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                . '<xdr:oneCellAnchor>'
                . '<xdr:from><xdr:col>0</xdr:col><xdr:colOff>0</xdr:colOff><xdr:row>0</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:from>'
                . '<xdr:ext cx="1428750" cy="571500"/>'
                . '<xdr:pic>'
                . '<xdr:nvPicPr><xdr:cNvPr id="1" name="Logo"/><xdr:cNvPicPr/></xdr:nvPicPr>'
                . '<xdr:blipFill><a:blip r:embed="rId1"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill>'
                . '<xdr:spPr><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr>'
                . '</xdr:pic>'
                . '<xdr:clientData/>'
                . '</xdr:oneCellAnchor>'
                . '</xdr:wsDr>';

            $drawingRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/image1.png"/>'
                . '</Relationships>';

            $sheetRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>'
                . '</Relationships>';
        }

        $contentTypesXml = implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">',
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>',
            '<Default Extension="xml" ContentType="application/xml"/>',
            $hasLogo ? '<Default Extension="png" ContentType="image/png"/>' : '',
            '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>',
            '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>',
            '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>',
            $hasLogo ? '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>' : '',
            '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>',
            '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>',
            '</Types>',
        ]);

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="' . $escape('Daftar Hadir') . '" sheetId="1" r:id="rId1"/>'
            . '</sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $coreXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" '
            . 'xmlns:dc="http://purl.org/dc/elements/1.1/" '
            . 'xmlns:dcterms="http://purl.org/dc/terms/" '
            . 'xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:title>' . $escape($title1) . '</dc:title>'
            . '<dc:creator>Absensi</dc:creator>'
            . '<cp:lastModifiedBy>Absensi</cp:lastModifiedBy>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . $escape(Carbon::now()->toIso8601String()) . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $escape(Carbon::now()->toIso8601String()) . '</dcterms:modified>'
            . '</cp:coreProperties>';

        $appXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" '
            . 'xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
            . '<Application>Absensi</Application>'
            . '</Properties>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('docProps/core.xml', $coreXml);
        $zip->addFromString('docProps/app.xml', $appXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        if ($hasLogo) {
            $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels', $sheetRelsXml);
            $zip->addFromString('xl/drawings/drawing1.xml', $drawingXml);
            $zip->addFromString('xl/drawings/_rels/drawing1.xml.rels', $drawingRelsXml);
            $zip->addFromString('xl/media/image1.png', $logoBytes);
        }

        $zip->close();

        return $xlsxPath;
    }

    protected function buildData(int $employeeId, int $year, int $month, ?string $lateRule = null): array
    {
        $employee = Employee::with(['type'])->findOrFail($employeeId);

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $holidays = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (Holiday $holiday) => $holiday->date->toDateString());

        $workShifts = WorkShift::orderBy('shift_name')->get(['id', 'shift_name', 'check_in_time', 'check_out_time']);
        $shiftNameMap = $workShifts->mapWithKeys(function (WorkShift $s) {
            return [$s->id => strtolower(trim((string) $s->shift_name))];
        });

        $pickShiftId = function (Employee $employee, Carbon $date) use ($workShifts, $shiftNameMap): ?int {
            if ($workShifts->isEmpty()) {
                return null;
            }

            $dow = (int) $date->dayOfWeekIso;

            $findId = function (callable $predicate) use ($workShifts, $shiftNameMap): ?int {
                foreach ($workShifts as $s) {
                    $name = $shiftNameMap[$s->id] ?? '';
                    if ($predicate($name)) {
                        return (int) $s->id;
                    }
                }
                return null;
            };

            if ($employee->isSecurity()) {
                return $findId(fn (string $name) => str_contains($name, 'pengamanan') || str_contains($name, 'satuan pengamanan') || str_contains($name, 'security'))
                    ?? (int) $workShifts->first()->id;
            }
            if ($employee->isPramubakti()) {
                return $findId(fn (string $name) => str_contains($name, 'pramubakti'))
                    ?? (int) $workShifts->first()->id;
            }

            $typeName = strtoupper((string) optional($employee->type)->name);
            if ($typeName === 'ASN') {
                if ($dow === 5) {
                    return $findId(fn (string $name) => str_contains($name, 'jumat') || str_contains($name, "jum'at"))
                        ?? $findId(fn (string $name) => str_contains($name, 'normal') && str_contains($name, 'asn'))
                        ?? $findId(fn (string $name) => str_contains($name, 'asn') && ! str_contains($name, 'non'));
                }
                return $findId(fn (string $name) => str_contains($name, 'normal') && str_contains($name, 'asn'))
                    ?? $findId(fn (string $name) => str_contains($name, 'asn') && ! str_contains($name, 'non') && ! str_contains($name, 'jumat') && ! str_contains($name, "jum'at"));
            }

            return $findId(fn (string $name) => str_contains($name, 'non asn')) ?? (int) $workShifts->first()->id;
        };

        $dateKeys = [];
        $cursor = $start->copy()->startOfDay();
        while ($cursor->lte($end)) {
            $dateKeys[] = $cursor->toDateString();
            $cursor->addDay();
        }

        $existingSchedules = EmployeeSchedule::query()
            ->where('employee_id', $employeeId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (EmployeeSchedule $s) => $s->date->toDateString());

        $nowTs = Carbon::now();
        $upsertRows = [];
        foreach ($dateKeys as $dateKey) {
            $date = Carbon::parse($dateKey);
            $isWeekend = in_array($date->dayOfWeekIso, [6, 7], true);
            $isHoliday = $holidays->has($dateKey);

            $existing = $existingSchedules->get($dateKey);

            if ($existing) {
                if ($existing->status === 'workday' && $existing->shift_id === null) {
                    $upsertRows[] = [
                        'employee_id' => $employeeId,
                        'date' => $dateKey,
                        'shift_id' => $pickShiftId($employee, $date),
                        'is_wfh' => (bool) $existing->is_wfh,
                        'status' => (string) $existing->status,
                        'created_at' => $existing->created_at ?? $nowTs,
                        'updated_at' => $nowTs,
                    ];
                }
                continue;
            }

            $typeName = strtoupper((string) optional($employee->type)->name);

            if ($employee->isSecurity()) {
                $defaultType = in_array((int) $date->dayOfWeekIso, [6, 7], true) ? 'LIBUR' : 'WFO';
            } elseif ($employee->isPramubakti()) {
                $defaultType = (int) $date->dayOfWeekIso === 7 ? 'LIBUR' : 'WFO';
            } elseif ($isWeekend || $isHoliday) {
                $defaultType = 'LIBUR';
            } elseif ($typeName === 'ASN') {
                $defaultType = (int) $date->dayOfWeekIso === 5 ? 'WFH' : 'WFO';
            } else {
                $defaultType = 'WFO';
            }

            if ($defaultType === 'LIBUR') {
                $upsertRows[] = [
                    'employee_id' => $employeeId,
                    'date' => $dateKey,
                    'shift_id' => null,
                    'is_wfh' => false,
                    'status' => 'off',
                    'created_at' => $nowTs,
                    'updated_at' => $nowTs,
                ];
            } else {
                $upsertRows[] = [
                    'employee_id' => $employeeId,
                    'date' => $dateKey,
                    'shift_id' => $pickShiftId($employee, $date),
                    'is_wfh' => $defaultType === 'WFH',
                    'status' => 'workday',
                    'created_at' => $nowTs,
                    'updated_at' => $nowTs,
                ];
            }
        }

        if ($upsertRows !== []) {
            DB::table('employee_schedules')->upsert(
                $upsertRows,
                ['employee_id', 'date'],
                ['shift_id', 'is_wfh', 'status', 'updated_at']
            );
        }

        $schedules = EmployeeSchedule::with('shift')
            ->where('employee_id', $employeeId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (EmployeeSchedule $schedule) => $schedule->date->toDateString());

        $attendances = Attendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (Attendance $attendance) => $attendance->date->toDateString());

        $leaves = LeaveRequest::with('type')
            ->where('employee_id', $employeeId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'approved')
            ->get()
            ->keyBy(fn (LeaveRequest $leave) => $leave->date->toDateString());

        $period = CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->startOfDay());

        $dayNamesId = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $typeName = strtoupper(optional($employee->type)->name ?? '');
        $isAsn = $typeName === 'ASN';

        $lateRuleMode = strtolower(trim((string) $lateRule));
        if (in_array($lateRuleMode, ['new', 'new_0930', '0930', 'cutoff_0930'], true)) {
            $lateRuleMode = 'new_0930';
        } else {
            $lateRuleMode = 'legacy';
        }

        $alpaLateLimitMinutes = 120;

        $days = [];

        foreach ($period as $date) {
            $dateKey = $date->toDateString();

            $schedule = $schedules->get($dateKey);
            $attendance = $attendances->get($dateKey);
            $leave = $leaves->get($dateKey);
            $holiday = $holidays->get($dateKey);

            $isWeekend = in_array($date->dayOfWeekIso, [6, 7], true);
            $isHoliday = $holiday !== null;

            if ($isAsn) {
                if ($isWeekend || $isHoliday) {
                    continue;
                }
            } else {
                if ($schedule === null && $attendance === null && $leave === null) {
                    continue;
                }

                if ($schedule !== null && $schedule->status === 'off' && $attendance === null && $leave === null) {
                    continue;
                }
            }

            $effectiveScheduleStatus = $schedule?->status;
            $effectiveIsWfh = (bool) ($schedule?->is_wfh ?? false);
            $effectiveShift = $schedule?->shift;

            $checkIn = $attendance?->check_in;
            $checkOut = $attendance?->check_out;

            $effectiveLateRuleMode = $lateRuleMode;
            if (($attendance?->method ?? null) === 'mobile') {
                $effectiveLateRuleMode = 'new_0930';
            }

            $status = '';

            $leaveName = '';
            $hasLatePermission = false;

            if ($leave) {
                $leaveName = strtoupper($leave->type?->name ?? '');

                if (str_contains($leaveName, 'SAKIT')) {
                    $status = 'SAKIT';
                } elseif (str_contains($leaveName, 'LUPA ABSEN MASUK')) {
                    $status = 'TIDAK ABSEN MASUK';
                } elseif (str_contains($leaveName, 'LUPA ABSEN PULANG')) {
                    $status = 'TIDAK ABSEN PULANG';
                } elseif (str_contains($leaveName, 'MASUK TERLAMBAT')) {
                    $status = 'IZIN MASUK TERLAMBAT';
                    $hasLatePermission = true;
                } elseif (str_contains($leaveName, 'PULANG CEPAT')) {
                    $status = 'PULANG CEPAT';
                    $hasLatePermission = true;
                } elseif (str_contains($leaveName, 'IZIN')) {
                    $status = 'IZIN';
                } elseif (str_contains($leaveName, 'CUTI')) {
                    $status = 'CUTI';
                } elseif (str_contains($leaveName, 'TANPA')) {
                    $status = 'TANPA KETERANGAN';
                } elseif (str_contains($leaveName, 'DINAS')) {
                    $status = 'DL';
                }

            }

            if ($isAsn && $effectiveShift && $checkIn && ! $hasLatePermission && ! $isWeekend && ! $isHoliday) {
                $shiftInTime = Carbon::parse($dateKey.' '.$effectiveShift->check_in_time);
                $limitTime = $shiftInTime->copy()->addMinutes($alpaLateLimitMinutes);

                if ($checkIn->gt($limitTime)) {
                    $status = 'ALPA';
                }
            }

            if ($effectiveShift && $checkIn && $status === '') {
                $shiftInTime = Carbon::parse($dateKey.' '.$effectiveShift->check_in_time);
                $lateMinutes = $shiftInTime->diffInMinutes($checkIn, false);

                if (! $hasLatePermission && $lateMinutes > $alpaLateLimitMinutes) {
                    $status = 'ALPA';
                }
            }

            if (! $leave) {
                if ($effectiveScheduleStatus !== 'off' && $effectiveIsWfh) {
                    $status = 'WFH';
                } elseif ($attendance === null && $effectiveScheduleStatus !== null && $effectiveScheduleStatus !== 'off') {
                    $status = 'ALPA';
                } elseif ($attendance !== null) {
                    if ($checkIn === null && $checkOut !== null) {
                        $status = 'TIDAK ABSEN MASUK';
                    } elseif ($checkIn !== null && $checkOut === null) {
                        $status = 'TIDAK ABSEN PULANG';
                    } elseif ($effectiveShift && $checkIn !== null && $checkOut !== null && $status === '') {
                        $shiftInTime = Carbon::parse($dateKey.' '.$effectiveShift->check_in_time);
                        $shiftOutTime = Carbon::parse($dateKey.' '.$effectiveShift->check_out_time);
                        if ($shiftOutTime->lte($shiftInTime)) {
                            $shiftOutTime->addDay();
                        }

                        $scheduledMinutes = max(0, $shiftOutTime->diffInMinutes($shiftInTime));
                        $inAt = Carbon::parse($dateKey.' '.$checkIn->format('H:i:s'));
                        $outAt = Carbon::parse($dateKey.' '.$checkOut->format('H:i:s'));
                        if ($outAt->lte($inAt)) {
                            $outAt->addDay();
                        }
                        $scheduledSeconds = $shiftOutTime->getTimestamp() - $shiftInTime->getTimestamp();
                        $scheduledMinutes = max(0, $scheduledSeconds > 0 ? intdiv($scheduledSeconds, 60) : 0);

                        $workSeconds = $outAt->getTimestamp() - $inAt->getTimestamp();
                        $workMinutes = max(0, $workSeconds > 0 ? intdiv($workSeconds, 60) : 0);
                        $rawLateMinutes = max(0, $scheduledMinutes - $workMinutes);
                        if (! $hasLatePermission && $rawLateMinutes > 0) {
                            if ($isAsn && $effectiveLateRuleMode === 'new_0930') {
                                $cutoffAt = Carbon::parse($dateKey . ' 09:30:00');
                                if ($inAt->gt($cutoffAt)) {
                                    $status = 'TL-3';
                                } else {
                                    $status = $rawLateMinutes <= 30 ? 'TL-1' : 'TL-2';
                                }
                            } else {
                                $status = 'TERLAMBAT';
                            }
                        }
                    }
                } elseif ($attendance === null && ($isWeekend || $isHoliday) && ($schedule === null || $schedule->status === 'off')) {
                    $status = $isHoliday ? 'LIBUR' : 'LIBUR WEEKEND';
                }
            }

            $needsParaf = true;

            if (! $isAsn && $schedule !== null && $schedule->status === 'off') {
                $needsParaf = false;
            }

            $dayLabel = $dayNamesId[$date->dayOfWeekIso] ?? $date->translatedFormat('l');

            $days[] = [
                'date' => $date->day,
                'day_name' => strtoupper($dayLabel),
                'check_in' => $checkIn ? $checkIn->format('H:i') : '',
                'check_out' => $checkOut ? $checkOut->format('H:i') : '',
                'status' => $status,
                'needs_paraf' => $needsParaf,
            ];
        }

        $chunkSize = 9;

        return [$employee, array_chunk($days, $chunkSize)];
    }
}
