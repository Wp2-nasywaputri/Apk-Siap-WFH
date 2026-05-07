<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\LeaveRequest;
use App\Services\PerformanceCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PerformancePageController extends Controller
{
    protected PerformanceCalculationService $service;

    public function __construct(PerformanceCalculationService $service)
    {
        $this->service = $service;
    }

    private function asnEmployeesQuery()
    {
        return Employee::query()
            ->whereHas('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['ASN']);
            })
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            });
    }

    private function filterToAsnEmployeeIds(?array $employeeIds): array
    {
        if ($employeeIds !== null && $employeeIds !== []) {
            return $this->asnEmployeesQuery()->whereIn('id', $employeeIds)->pluck('id')->all();
        }

        return $this->asnEmployeesQuery()->pluck('id')->all();
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
        $isSuperAdmin = $user && $user->isSuperAdmin();

        $now = Carbon::now();

        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
        $employeeId = $request->input('employee_id');
        $lateRule = $request->input('late_rule');
        $lateRule = $request->input('late_rule');
        $lateRule = $request->input('late_rule');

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

        $dashboard = null;

        if ($isAdmin) {
            $asnEmployeeIds = $this->filterToAsnEmployeeIds($employeeIds);

            if ($employeeIds !== null && $employeeIds !== [] && $asnEmployeeIds === []) {
                $results = [];
                $employees = collect();
            } else {
                $results = $this->service->calculate($year, $month, $asnEmployeeIds, $lateRule);
                $employees = $this->asnEmployeesQuery()
                    ->orderByRaw('COALESCE(sort_order, 999999)')
                    ->orderBy('name')
                    ->get()
                    ->keyBy('id');
            }

            $totalEmployees = $this->asnEmployeesQuery()->count();

            $workdayCount = EmployeeSchedule::where('date', $today->toDateString())
                ->where('status', 'workday')
                ->whereHas('employee.type', function ($q) {
                    $q->whereRaw('upper(name) = ?', ['ASN']);
                })
                ->count();

            $presentToday = Attendance::whereDate('date', $today->toDateString())
                ->whereNotNull('check_in')
                ->whereHas('employee.type', function ($q) {
                    $q->whereRaw('upper(name) = ?', ['ASN']);
                })
                ->count();

            $lateToday = Attendance::whereDate('date', $today->toDateString())
                ->where('status', 'late')
                ->whereHas('employee.type', function ($q) {
                    $q->whereRaw('upper(name) = ?', ['ASN']);
                })
                ->count();

            $absentToday = max(0, $workdayCount - $presentToday);

            $summary = [
                'total_employees' => $totalEmployees,
                'present_today' => $presentToday,
                'late_today' => $lateToday,
                'absent_today' => $absentToday,
            ];

            $rangeDays = (int) $request->input('range_days', 14);
            if ($rangeDays < 7) {
                $rangeDays = 7;
            }
            if ($rangeDays > 31) {
                $rangeDays = 31;
            }

            $dashboard = $this->buildAdminDashboard($today, $rangeDays, $results, $asnEmployeeIds);
            $dashboard['is_super_admin'] = $isSuperAdmin;
        } else {
            $selfEmployee = null;
            if ($user) {
                $selfEmployee = Employee::findForUser($user);
            }

            if ($selfEmployee && ! $selfEmployee->isAsn()) {
                abort(403);
            }

            if ($selfEmployee) {
                $employeeIds = [$selfEmployee->id];
                $employees = collect([$selfEmployee])->keyBy('id');

                $results = $this->service->calculate($year, $month, $employeeIds, $lateRule);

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
            'lateRule' => $lateRule,
            'summary' => $summary,
            'dashboard' => $dashboard,
        ]);
    }

    private function buildAdminDashboard(Carbon $today, int $rangeDays, $results, ?array $employeeIds): array
    {
        $start = $today->copy()->subDays($rangeDays - 1)->toDateString();
        $end = $today->toDateString();

        $scheduleQuery = EmployeeSchedule::query()
            ->whereBetween('date', [$start, $end])
            ->whereHas('employee.type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['ASN']);
            });

        $attendanceQuery = Attendance::query()
            ->whereBetween('date', [$start, $end])
            ->whereHas('employee.type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['ASN']);
            });

        if ($employeeIds !== null) {
            $scheduleQuery->whereIn('employee_id', $employeeIds);
            $attendanceQuery->whereIn('employee_id', $employeeIds);
        }

        $workdayCounts = (clone $scheduleQuery)
            ->selectRaw('date, count(*) as c')
            ->where('status', 'workday')
            ->groupBy('date')
            ->pluck('c', 'date')
            ->all();

        $lateCounts = (clone $attendanceQuery)
            ->selectRaw('date, count(*) as c')
            ->where('status', 'late')
            ->groupBy('date')
            ->pluck('c', 'date')
            ->all();

        $presentNonLateCounts = (clone $attendanceQuery)
            ->selectRaw('date, count(*) as c')
            ->whereNotNull('check_in')
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'late');
            })
            ->groupBy('date')
            ->pluck('c', 'date')
            ->all();

        $wfhScheduleRows = (clone $scheduleQuery)
            ->where('is_wfh', true)
            ->get(['date', 'employee_id'])
            ->groupBy(fn ($r) => $r->date->toDateString());

        $mobileAttendanceRows = (clone $attendanceQuery)
            ->where('method', 'mobile')
            ->get(['date', 'employee_id'])
            ->groupBy(fn ($r) => $r->date->toDateString());

        $period = CarbonPeriod::create($start, $end);

        $trend = [];
        $chartMax = 0;

        foreach ($period as $date) {
            $dateKey = $date->toDateString();
            $workday = (int) ($workdayCounts[$dateKey] ?? 0);

            $late = (int) ($lateCounts[$dateKey] ?? 0);
            $presentNonLate = (int) ($presentNonLateCounts[$dateKey] ?? 0);

            $late = min($late, $workday);
            $present = min($presentNonLate, max(0, $workday - $late));
            $absent = max(0, $workday - ($late + $present));

            $wfhIds = [];
            foreach (($wfhScheduleRows[$dateKey] ?? collect()) as $row) {
                $wfhIds[$row->employee_id] = true;
            }
            foreach (($mobileAttendanceRows[$dateKey] ?? collect()) as $row) {
                $wfhIds[$row->employee_id] = true;
            }
            $wfh = count($wfhIds);

            $chartMax = max($chartMax, $workday, $wfh);

            $trend[] = [
                'date' => $dateKey,
                'label' => $date->translatedFormat('d M'),
                'workday' => $workday,
                'present' => $present,
                'late' => $late,
                'absent' => $absent,
                'wfh' => $wfh,
            ];
        }

        $todayAttendanceQuery = Attendance::query()
            ->whereDate('date', $today->toDateString())
            ->whereHas('employee.type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['ASN']);
            })
            ->with('employee');

        if ($employeeIds !== null) {
            $todayAttendanceQuery->whereIn('employee_id', $employeeIds);
        }

        $todayAttendances = $todayAttendanceQuery->get();

        $pendingCorrectionsCount = Attendance::query()
            ->when($employeeIds !== null, fn ($q) => $q->whereIn('employee_id', $employeeIds))
            ->where('correction_status', 'pending')
            ->whereHas('employee.type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['ASN']);
            })
            ->count();

        $missingCheckout = $todayAttendances
            ->filter(fn ($a) => $a->check_in !== null && $a->check_out === null)
            ->values();

        $missingSelfieIn = $todayAttendances
            ->filter(function ($a) {
                if ($a->check_in === null) {
                    return false;
                }
                $notes = $a->notes;
                return ! (is_string($notes) && Str::contains($notes, '/'));
            })
            ->values();

        $missingSelfieOut = $todayAttendances
            ->filter(fn ($a) => $a->check_out !== null && empty($a->selfie_path_out))
            ->values();

        $topLate = collect($results)
            ->sortByDesc('late_count')
            ->take(8)
            ->values()
            ->all();

        $topAlpa = collect($results)
            ->sortByDesc('alpa_count')
            ->take(8)
            ->values()
            ->all();

        return [
            'range_days' => $rangeDays,
            'chart_max' => max(1, $chartMax),
            'trend' => $trend,
            'kpi' => [
                'wfh_today' => (int) (($trend[count($trend) - 1]['wfh'] ?? 0)),
                'pending_corrections' => $pendingCorrectionsCount,
                'missing_checkout_today' => $missingCheckout->count(),
                'missing_selfie_in_today' => $missingSelfieIn->count(),
                'missing_selfie_out_today' => $missingSelfieOut->count(),
            ],
            'needs_action' => [
                'missing_checkout' => $missingCheckout->take(8)->all(),
                'missing_selfie_in' => $missingSelfieIn->take(8)->all(),
                'missing_selfie_out' => $missingSelfieOut->take(8)->all(),
            ],
            'top' => [
                'late' => $topLate,
                'alpa' => $topAlpa,
            ],
            'today' => $today->toDateString(),
        ];
    }

    public function export(Request $request): StreamedResponse
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $now = Carbon::now();

        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
        $employeeId = $request->input('employee_id');
        $lateRule = $request->input('late_rule');

        $employeeIds = null;

        if ($user->isEmployee()) {
            $selfEmployee = Employee::findForUser($user);
            if (! $selfEmployee || ! $selfEmployee->isAsn()) {
                abort(403);
            }
            $employeeIds = [$selfEmployee->id];
        } elseif ($employeeId) {
            $employeeIds = [(int) $employeeId];
        }

        $asnEmployeeIds = $this->filterToAsnEmployeeIds($employeeIds);
        $results = $asnEmployeeIds === [] ? [] : $this->service->calculate($year, $month, $asnEmployeeIds, $lateRule);

        $employees = $this->asnEmployeesQuery()
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get()
            ->keyBy('id');

        $fileName = 'performance_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.csv';

        $callback = function () use ($results, $employees) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Pegawai',
                'Jenis_pegawai',
                'Tahun',
                'Bulan',
                'Telat_kali',
                'TL1_kali',
                'TL2_kali',
                'Pulang_cepat_kali',
                'Tidak_absen_kali',
                'Alpa_hari',
                'Total_telat_menit',
                'Total_absen_hari',
                'Lembur_menit',
                'Izin_hari',
                'Cuti_hari',
                'Dinas_luar_hari',
                'Tugas_belajar_hari',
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
                    $row['tl1_count'] ?? 0,
                    $row['tl2_count'] ?? 0,
                    $row['early_leave_count'],
                    $row['missing_attendance_count'],
                    $row['alpa_count'],
                    $row['total_late_minutes'],
                    $row['total_absent_days'],
                    $row['total_overtime_minutes'],
                    $row['izin_days'] ?? 0,
                    $row['cuti_days'] ?? 0,
                    $row['dinas_luar_days'] ?? 0,
                    $row['tugas_belajar_days'] ?? 0,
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

    public function pdf(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $now = Carbon::now();

        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
        $employeeId = $request->input('employee_id');
        $lateRule = $request->input('late_rule');

        $employeeIds = null;

        if ($user->isEmployee()) {
            $selfEmployee = Employee::findForUser($user);
            if (! $selfEmployee || ! $selfEmployee->isAsn()) {
                abort(403);
            }
            $employeeIds = [$selfEmployee->id];
            $employeeId = (string) $selfEmployee->id;
        } elseif ($employeeId) {
            $employeeIds = [(int) $employeeId];
        }

        $asnEmployeeIds = $this->filterToAsnEmployeeIds($employeeIds);
        $results = $asnEmployeeIds === [] ? [] : $this->service->calculate($year, $month, $asnEmployeeIds, $lateRule);

        $employees = $this->asnEmployeesQuery()
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get()
            ->keyBy('id');

        $pdf = Pdf::loadView('performance.performance_pdf', [
            'results' => $results,
            'employees' => $employees,
            'year' => $year,
            'month' => $month,
            'employeeId' => $employeeId,
            'lateRule' => $lateRule,
        ])->setPaper('a4', 'landscape');

        $fileName = 'performance_tukin_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($fileName);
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
            ->keyBy(function (EmployeeSchedule $s) {
                return $s->date->toDateString();
            });

        $attendances = $employee->attendances()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(function (Attendance $a) {
                return $a->date->toDateString();
            });

        $leaves = LeaveRequest::with('type')
            ->where('employee_id', $employeeId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'approved')
            ->get()
            ->keyBy(function (LeaveRequest $l) {
                return $l->date->toDateString();
            });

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
            $leave = $leaves->get($dateKey);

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

            $leaveTypeUpper = strtoupper(trim((string) ($leave?->type?->name ?? '')));
            $isRealLeave = $leave !== null && (
                str_contains($leaveTypeUpper, 'DINAS')
                || str_contains($leaveTypeUpper, 'IZIN')
                || str_contains($leaveTypeUpper, 'SAKIT')
                || str_contains($leaveTypeUpper, 'CUTI')
                || str_contains($leaveTypeUpper, 'TANPA')
                || str_contains($leaveTypeUpper, 'MANGKIR')
                || str_contains($leaveTypeUpper, 'MASUK TERLAMBAT')
                || str_contains($leaveTypeUpper, 'PULANG CEPAT')
            );

            if ($isRealLeave) {
                $lateMinutes = 0;
                $workedMinutes = null;
            } elseif ($attendance === null) {
                if ($schedule->is_wfh) {
                    $lateMinutes = 0;
                    $workedMinutes = null;
                } else {
                    $alpa = true;
                    $status = 'alpa';
                }
            } elseif ($checkIn === null || $checkOut === null) {
                $missingAttendance = true;
                $status = 'missing_attendance';
            } else {
                $inAt = Carbon::parse($dateKey . ' ' . $checkIn->format('H:i:s'));
                $outAt = Carbon::parse($dateKey . ' ' . $checkOut->format('H:i:s'));
                if ($outAt->lte($inAt)) {
                    $outAt->addDay();
                }
                $workSeconds = $outAt->getTimestamp() - $inAt->getTimestamp();
                $workedMinutes = max(0, $workSeconds > 0 ? intdiv($workSeconds, 60) : 0);

                $scheduledSeconds = $shiftOut->getTimestamp() - $shiftIn->getTimestamp();
                $scheduledMinutes = max(0, $scheduledSeconds > 0 ? intdiv($scheduledSeconds, 60) : 0);

                $lateMinutes = max(0, $scheduledMinutes - $workedMinutes);

                if ($outAt->lt($shiftOut) && $workedMinutes < $shiftOut->diffInMinutes($shiftIn)) {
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
