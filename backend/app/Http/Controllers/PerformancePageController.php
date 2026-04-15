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

        $today = Carbon::today();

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
