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
            $selfEmployeeId = Employee::findIdForUser($user);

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

    public function dailyRecapPdf(Request $request)
    {
        $this->ensureAdmin();
        $date = $request->input('date', Carbon::today()->toDateString());
        
        $employees = Employee::orderBy('name')->get();
        $attendances = Attendance::where('date', $date)->get()->keyBy('employee_id');
        
        $data = $employees->map(function($emp) use ($attendances) {
            $att = $attendances->get($emp->id);
            
            $isIos = false;
            if ($att) {
                if ($att->correction_reason === 'Absen Manual Pengguna IOS') {
                    $isIos = true;
                } elseif ($att->method === 'mobile' && str_contains(strtolower($att->admin_notes ?? ''), 'ios')) {
                    $isIos = true;
                }
            }

            return [
                'name' => $emp->name,
                'position' => $emp->position,
                'check_in' => $att?->check_in?->format('H:i'),
                'check_out' => $att?->check_out?->format('H:i'),
                'status' => $att?->status ?? 'absent',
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

    public function wfhDailyPdf(Request $request)
    {
        $this->ensureAdmin();
        $date = $request->input('date', Carbon::today()->toDateString());
        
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
            
        $employees = Employee::whereIn('id', $allWfhIds)->orderBy('name')->get();
        $attendances = Attendance::where('date', $date)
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
            
        $data = $employees->map(function ($emp) use ($attendances, $leaves, $mapLeaveStatus) {
            $att = $attendances->get($emp->id);
            $leave = $leaves->get($emp->id);

            $isIos = (bool) ($emp->is_ios_user ?? false);

            $status = 'absent';
            if ($leave) {
                $status = $mapLeaveStatus($leave);
            } elseif (! $att) {
                $status = 'absent';
            } else {
                $checkIn = $att->check_in;
                $checkOut = $att->check_out;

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
                    $status = $att->status ?? 'present';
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
                'check_in' => $att?->check_in?->format('H:i'),
                'check_out' => $att?->check_out?->format('H:i'),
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
        
        $employees = Employee::orderBy('name')->get();
        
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
        $this->ensureAdmin();
        $date = $request->input('date', Carbon::today()->toDateString());
        
        $employees = Employee::orderBy('name')->get();
        $attendances = Attendance::where('date', $date)->get()->keyBy('employee_id');
        
        $callback = function() use ($date, $employees, $attendances) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ["REKAP ABSENSI HARIAN PEGAWAI"]);
            fputcsv($file, ["BAWASLU KABUPATEN MAJALENGKA"]);
            fputcsv($file, ["Tanggal:", $date]);
            fputcsv($file, []);
            fputcsv($file, ["NO", "NAMA PEGAWAI", "JABATAN", "MASUK", "PULANG", "STATUS", "METODE", "KETERANGAN"]);
            
            foreach ($employees as $index => $emp) {
                $att = $attendances->get($emp->id);
                fputcsv($file, [
                    $index + 1,
                    $emp->name,
                    $emp->position,
                    $att?->check_in?->format('H:i') ?? '-',
                    $att?->check_out?->format('H:i') ?? '-',
                    strtoupper($att?->status ?? 'ABSENT'),
                    strtoupper($att?->method ?? '-'),
                    $att?->admin_notes ?: ($att?->notes && !str_contains($att->notes, '/') ? $att->notes : '-'),
                ]);
            }
            fclose($file);
        };

        return response()->streamDownload($callback, 'rekap_harian_' . $date . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function wfhDailyExcel(Request $request)
    {
        $this->ensureAdmin();
        $date = $request->input('date', Carbon::today()->toDateString());
        
        $wfhScheduleIds = EmployeeSchedule::where('date', $date)
            ->where('is_wfh', true)
            ->pluck('employee_id')
            ->toArray();
            
        $mobileAttendanceIds = Attendance::where('date', $date)
            ->where('method', 'mobile')
            ->pluck('employee_id')
            ->toArray();
            
        $allWfhIds = array_unique(array_merge($wfhScheduleIds, $mobileAttendanceIds));
            
        $employees = Employee::whereIn('id', $allWfhIds)->orderBy('name')->get();
        $attendances = Attendance::where('date', $date)
            ->whereIn('employee_id', $allWfhIds)
            ->get()
            ->keyBy('employee_id');
            
        $callback = function() use ($date, $employees, $attendances) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ["REKAP PRESENSI WFH HARIAN"]);
            fputcsv($file, ["BAWASLU KABUPATEN MAJALENGKA"]);
            fputcsv($file, ["Tanggal:", $date]);
            fputcsv($file, []);
            fputcsv($file, ["NO", "NAMA PEGAWAI", "JAM MASUK", "JAM PULANG", "LOKASI MASUK (ALAMAT)", "LOKASI PULANG (ALAMAT)"]);
            
            foreach ($employees as $index => $emp) {
                $att = $attendances->get($emp->id);
                fputcsv($file, [
                    $index + 1,
                    $emp->name,
                    $att?->check_in?->format('H:i') ?? '-',
                    $att?->check_out?->format('H:i') ?? '-',
                    $att?->address ?? '-',
                    $att?->address_out ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->streamDownload($callback, 'rekap_wfh_harian_' . $date . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function wfhMonthlyExcel(Request $request)
    {
        $this->ensureAdmin();
        $month = $request->input('month', Carbon::today()->format('Y-m'));
        [$year, $m] = explode('-', $month);
        $start = Carbon::create($year, $m, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        
        $employees = Employee::orderBy('name')->get();
        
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
        
        $employees = Employee::with('type')->orderBy('name')->get();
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
                    $status = 'IZIN MASUK TERLAMBAT';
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
                } elseif ($attendance !== null) {
                    if ($checkIn === null && $checkOut !== null) {
                        $status = 'TIDAK ABSEN MASUK';
                    } elseif ($checkIn !== null && $checkOut === null) {
                        $status = 'TIDAK ABSEN PULANG';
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
