<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Services\PerformanceCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AttendanceReportController extends Controller
{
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

        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $selfEmployee = null;

        if (! $isAdmin && $user) {
            $selfEmployee = Employee::where('email', $user->email)->first();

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

            [$employee, $rows] = $this->buildData($employeeIdInt, $year, $month);

            $results = $this->performance->calculate($year, $month, [$employeeIdInt]);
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
                } elseif ($status === 'IZIN' || $status === 'MASUK TERLAMBAT > 2 JAM' || $status === 'PULANG CEPAT') {
                    $summaryLeave['IZIN']++;
                } elseif ($status === 'CUTI') {
                    $summaryLeave['CUTI']++;
                } elseif (in_array($status, ['ALPA', 'TIDAK ABSEN MASUK', 'TIDAK ABSEN PULANG', 'TANPA KETERANGAN'], true)) {
                    $summaryLeave['ALPA']++;
                }
            }
        }

        $employees = $isAdmin
            ? Employee::orderBy('name')->get()
            : ($selfEmployee ? collect([$selfEmployee]) : collect());

        return view('reports.attendance', compact(
            'employees',
            'employee',
            'rows',
            'year',
            'month',
            'employeeId',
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

        if (! $isAdmin && $user) {
            $selfEmployeeId = Employee::where('email', $user->email)->value('id');

            if (! $selfEmployeeId) {
                abort(403);
            }

            $employeeId = (int) $selfEmployeeId;
        }

        [$employee, $rows] = $this->buildData($employeeId, $year, $month);

        $results = $this->performance->calculate($year, $month, [$employeeId]);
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
            } elseif ($status === 'IZIN' || $status === 'MASUK TERLAMBAT > 2 JAM' || $status === 'PULANG CEPAT') {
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

    protected function buildData(int $employeeId, int $year, int $month): array
    {
        $employee = Employee::with('type')->findOrFail($employeeId);

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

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
            ->get()
            ->keyBy(fn (LeaveRequest $leave) => $leave->date->toDateString());

        $holidays = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (Holiday $holiday) => $holiday->date->toDateString());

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

            $checkIn = $attendance?->check_in;
            $checkOut = $attendance?->check_out;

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
                    $status = 'MASUK TERLAMBAT > 2 JAM';
                    $hasLatePermission = true;
                } elseif (str_contains($leaveName, 'PULANG CEPAT')) {
                    $status = 'PULANG CEPAT';
                } elseif (str_contains($leaveName, 'IZIN')) {
                    $status = 'IZIN';
                } elseif (str_contains($leaveName, 'CUTI')) {
                    $status = 'CUTI';
                } elseif (str_contains($leaveName, 'TANPA')) {
                    $status = 'TANPA KETERANGAN';
                } elseif (str_contains($leaveName, 'DINAS')) {
                    $status = 'DL';
                }

                if (! $hasLatePermission && str_contains($leaveName, 'TERLAMBAT')) {
                    $hasLatePermission = true;
                }
            }

            // Aturan khusus: ASN telat lebih dari 2 jam dari jam kerja pagi standar (07:30)
            // tanpa ada izin "terlambat" dianggap ALPA, walaupun pulangnya melebihi jam kerja.
            if ($isAsn && $checkIn && ! $hasLatePermission && ! $isWeekend && ! $isHoliday) {
                $limitTime = Carbon::parse($dateKey.' 09:30:00');

                if ($checkIn->gt($limitTime)) {
                    $status = 'ALPA';
                }
            }

            if ($schedule && $schedule->shift && $checkIn && $status === '') {
                $shiftInTime = Carbon::parse($dateKey.' '.$schedule->shift->check_in_time);
                $lateMinutes = $shiftInTime->diffInMinutes($checkIn, false);

                if (! $hasLatePermission && $lateMinutes > $alpaLateLimitMinutes) {
                    $status = 'ALPA';
                }
            }

            if (! $leave) {
                if ($schedule && $schedule->is_wfh) {
                    $status = 'WFH';
                } elseif ($attendance === null && $schedule !== null && $schedule->status !== 'off') {
                    $status = 'ALPA';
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
