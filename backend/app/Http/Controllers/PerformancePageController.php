<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Services\PerformanceCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PerformancePageController extends Controller
{
    protected PerformanceCalculationService $service;

    public function __construct(PerformanceCalculationService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $now = Carbon::now();

        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
        $employeeId = $request->input('employee_id');

        $employeeIds = null;
        $employees = collect();

        if ($employeeId) {
            $employeeIds = [(int) $employeeId];
        }

        $today = Carbon::today();
        $summary = [
            'total_employees' => 0,
            'present_today' => 0,
            'late_today' => 0,
            'absent_today' => 0,
        ];

        if ($isAdmin) {
            $results = $this->service->calculate($year, $month, $employeeIds);
            $employees = Employee::orderBy('name')->get()->keyBy('id');

            $totalEmployees = Employee::count();

            $workdayCount = EmployeeSchedule::where('date', $today->toDateString())
                ->where('status', 'workday')
                ->count();

            $presentToday = Attendance::whereDate('date', $today->toDateString())
                ->whereNotNull('check_in')
                ->count();

            $lateToday = Attendance::whereDate('date', $today->toDateString())
                ->where('status', 'late')
                ->count();

            $absentToday = max(0, $workdayCount - $presentToday);

            $summary = [
                'total_employees' => $totalEmployees,
                'present_today' => $presentToday,
                'late_today' => $lateToday,
                'absent_today' => $absentToday,
            ];
        } else {
            $selfEmployee = null;
            if ($user) {
                $selfEmployee = Employee::findForUser($user);
            }

            if ($selfEmployee) {
                $employeeIds = [$selfEmployee->id];
                $employees = collect([$selfEmployee])->keyBy('id');

                $results = $this->service->calculate($year, $month, $employeeIds);

                $scheduleTodayExists = EmployeeSchedule::where('employee_id', $selfEmployee->id)
                    ->where('date', $today->toDateString())
                    ->where('status', 'workday')
                    ->exists();

                $attendanceToday = Attendance::where('employee_id', $selfEmployee->id)
                    ->whereDate('date', $today->toDateString())
                    ->first();

                $presentToday = $attendanceToday && $attendanceToday->check_in ? 1 : 0;
                $lateToday = $attendanceToday && $attendanceToday->status === 'late' ? 1 : 0;
                $absentToday = $scheduleTodayExists && (! $attendanceToday || ! $attendanceToday->check_in) ? 1 : 0;

                $summary = [
                    'total_employees' => 1,
                    'present_today' => $presentToday,
                    'late_today' => $lateToday,
                    'absent_today' => $absentToday,
                ];
            } else {
                $results = collect();
            }
        }

        return view('performance.index', [
            'results' => $results,
            'employees' => $employees,
            'year' => $year,
            'month' => $month,
            'employeeId' => $employeeId,
            'summary' => $summary,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $now = Carbon::now();

        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
        $employeeId = $request->input('employee_id');

        $employeeIds = null;

        if ($employeeId) {
            $employeeIds = [(int) $employeeId];
        }

        $results = $this->service->calculate($year, $month, $employeeIds);

        $employees = Employee::orderBy('name')->get()->keyBy('id');

        $fileName = 'performance_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.csv';

        $callback = function () use ($results, $employees) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Pegawai',
                'Jenis_pegawai',
                'Tahun',
                'Bulan',
                'Telat_kali',
                'Pulang_cepat_kali',
                'Tidak_absen_kali',
                'Alpa_hari',
                'Total_telat_menit',
                'Total_absen_hari',
                'Lembur_menit',
                'Potongan_persen',
                'Dasar_potong_tukin',
                'Jenis_dasar_potong',
                'Potongan_rupiah',
                'Diterima',
            ]);

            foreach ($results as $row) {
                $employee = $employees[$row['employee_id']] ?? null;

                fputcsv($handle, [
                    $employee?->name,
                    $row['employee_type_name'] ?? $employee?->type?->name,
                    $row['year'],
                    $row['month'],
                    $row['late_count'],
                    $row['early_leave_count'],
                    $row['missing_attendance_count'],
                    $row['alpa_count'],
                    $row['total_late_minutes'],
                    $row['total_absent_days'],
                    $row['total_overtime_minutes'],
                    $row['penalty_percent_total'],
                    $row['base_amount'] ?? ($row['base_allowance'] ?? 0),
                    $row['amount_type'] ?? '',
                    $row['deduction'],
                    $row['total_allowance'],
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function detail(Request $request, int $employeeId)
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        if ($user->isEmployee()) {
            $selfEmployee = Employee::findForUser($user);
            if (! $selfEmployee || $selfEmployee->id !== $employeeId) {
                abort(403);
            }
        }

        $now = Carbon::now();

        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);

        $employee = Employee::findOrFail($employeeId);

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $schedules = $employee->schedules()
            ->with('shift')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy('date');

        $attendances = $employee->attendances()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy('date');

        $rows = [];

        $period = new \DatePeriod(
            $start->copy()->startOfDay(),
            new \DateInterval('P1D'),
            $end->copy()->addDay()->startOfDay()
        );

        foreach ($period as $date) {
            $dateKey = $date->format('Y-m-d');

            $schedule = $schedules->get($dateKey);

            if ($schedule === null || $schedule->status === 'off') {
                continue;
            }

            $shift = $schedule->shift;

            if ($shift === null) {
                continue;
            }

            $attendance = $attendances->get($dateKey);

            $shiftIn = Carbon::parse($dateKey . ' ' . $shift->check_in_time);
            $shiftOut = Carbon::parse($dateKey . ' ' . $shift->check_out_time);
            if ($shiftOut->lte($shiftIn)) {
                $shiftOut->addDay();
            }

            $checkIn = $attendance?->check_in;
            $checkOut = $attendance?->check_out;

            $lateMinutes = null;
            $workedMinutes = null;
            $status = 'workday';
            $earlyLeave = false;
            $missingAttendance = false;
            $alpa = false;

            if ($attendance === null) {
                $alpa = true;
                $status = 'alpa';
            } elseif ($checkIn === null || $checkOut === null) {
                $missingAttendance = true;
                $status = 'missing_attendance';
            } else {
                $workedMinutes = max(0, $checkOut->diffInMinutes($checkIn));

                if ($checkIn->gt($shiftIn)) {
                    $lateMinutes = $checkIn->diffInMinutes($shiftIn);
                } else {
                    $lateMinutes = 0;
                }

                if ($checkOut->lt($shiftOut) && $workedMinutes < $shiftOut->diffInMinutes($shiftIn)) {
                    $earlyLeave = true;
                }
            }

            $rows[] = [
                'date' => $dateKey,
                'shift_in' => $shiftIn,
                'shift_out' => $shiftOut,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'late_minutes' => $lateMinutes,
                'worked_minutes' => $workedMinutes,
                'early_leave' => $earlyLeave,
                'missing_attendance' => $missingAttendance,
                'alpa' => $alpa,
                'status' => $status,
            ];
        }

        return view('performance.detail', [
            'employee' => $employee,
            'rows' => $rows,
            'year' => $year,
            'month' => $month,
        ]);
    }
}
