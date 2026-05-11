<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\FingerprintLog;
use App\Models\EmployeeOvertime;
use App\Models\MealAllowanceSetting;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OvertimeReportController extends Controller
{
    protected function diffMinutes(Carbon $from, Carbon $to): int
    {
        $seconds = $to->getTimestamp() - $from->getTimestamp();

        if ($seconds <= 0) {
            return 0;
        }

        return intdiv($seconds, 60);
    }

    protected function monthPeriod(int $year, int $month): array
    {
        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        return [$start, $end];
    }

    protected function buildAllDetailData(int $year, int $month): array
    {
        [$start, $end] = $this->monthPeriod($year, $month);
        $yearStart = Carbon::create($year, 1, 1)->startOfDay();
        $prevMonthEnd = $start->copy()->subDay()->endOfDay();

        $settings = Setting::whereIn('key', ['max_overtime_minutes_per_day', 'max_overtime_days_per_year'])->get()->keyBy('key');
        $maxOvertimeMinutesPerDay = (int) ($settings->get('max_overtime_minutes_per_day')?->value ?? 180);
        $maxOvertimeDaysPerYear = (int) ($settings->get('max_overtime_days_per_year')?->value ?? 18);

        $mealSettings = MealAllowanceSetting::all();
        $rateMap = $mealSettings->mapWithKeys(function (MealAllowanceSetting $ms) {
            $type = strtoupper(trim((string) ($ms->tipe_asn ?? '')));
            $gol = strtoupper(trim((string) ($ms->golongan ?? '')));
            return [$type . '|' . $gol => $ms];
        });

        $logs = FingerprintLog::whereBetween('datetime', [$start, $end])
            ->whereIn('event_type', [4, 5])
            ->orderBy('datetime')
            ->get()
            ->groupBy(function (FingerprintLog $log) {
                $dateKey = $log->datetime->toDateString();
                return $log->employee_id . '|' . $dateKey;
            });

        $manualOvertimes = EmployeeOvertime::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->groupBy(function (EmployeeOvertime $overtime) {
                $dateKey = $overtime->date?->toDateString() ?? (string) $overtime->date;
                return $overtime->employee_id . '|' . $dateKey;
            });

        $priorLogs = collect();
        $priorManualOvertimes = collect();
        if ($prevMonthEnd->gte($yearStart)) {
            $priorLogs = FingerprintLog::whereBetween('datetime', [$yearStart, $prevMonthEnd])
                ->whereIn('event_type', [4, 5])
                ->orderBy('datetime')
                ->get()
                ->groupBy(function (FingerprintLog $log) {
                    $dateKey = $log->datetime->toDateString();
                    return $log->employee_id . '|' . $dateKey;
                });

            $priorManualOvertimes = EmployeeOvertime::whereBetween('date', [$yearStart->toDateString(), $prevMonthEnd->toDateString()])
                ->get()
                ->groupBy(function (EmployeeOvertime $overtime) {
                    $dateKey = $overtime->date?->toDateString() ?? (string) $overtime->date;
                    return $overtime->employee_id . '|' . $dateKey;
                });
        }

        $employeeIds = $logs->keys()
            ->merge($manualOvertimes->keys())
            ->merge($priorLogs->keys())
            ->merge($priorManualOvertimes->keys())
            ->map(function (string $key) {
                return (int) explode('|', $key, 2)[0];
            })
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values();

        if ($employeeIds->isEmpty()) {
            return [[], 0];
        }

        $employees = Employee::whereIn('id', $employeeIds)
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get()
            ->keyBy('id');

        $rows = [];
        $totalMinutes = 0;
        $totalPay = 0;

        $datesByEmployee = [];
        foreach ($logs as $key => $_items) {
            [$empIdStr, $dateKey] = explode('|', (string) $key, 2);
            $empId = (int) $empIdStr;
            $datesByEmployee[$empId][$dateKey] = true;
        }
        foreach ($manualOvertimes as $key => $_items) {
            [$empIdStr, $dateKey] = explode('|', (string) $key, 2);
            $empId = (int) $empIdStr;
            $datesByEmployee[$empId][$dateKey] = true;
        }

        $priorDatesByEmployee = [];
        foreach ($priorLogs as $key => $dayLogs) {
            [$empIdStr, $dateKey] = explode('|', (string) $key, 2);
            $empId = (int) $empIdStr;

            $overtimeIn = $dayLogs->where('event_type', 4)->sortBy('datetime')->first();
            $overtimeOut = $dayLogs->where('event_type', 5)->sortByDesc('datetime')->first();
            if (! $overtimeIn || ! $overtimeOut) {
                continue;
            }

            $from = $overtimeIn->datetime->copy();
            $to = $overtimeOut->datetime->copy();
            if (! $to->gt($from)) {
                continue;
            }

            $minutes = $this->diffMinutes($from, $to);
            if ($minutes <= 0) {
                continue;
            }

            $priorDatesByEmployee[$empId][$dateKey] = true;
        }
        foreach ($priorManualOvertimes as $key => $items) {
            [$empIdStr, $dateKey] = explode('|', (string) $key, 2);
            $empId = (int) $empIdStr;

            $manual = $items->sortByDesc('id')->first();
            if (! $manual) {
                continue;
            }

            $minutes = 0;
            if ($manual->duration_minutes !== null) {
                $minutes = max(0, (int) $manual->duration_minutes);
            } elseif ($manual->start_time && $manual->end_time) {
                $manualFrom = Carbon::parse($dateKey . ' ' . $manual->start_time);
                $manualTo = Carbon::parse($dateKey . ' ' . $manual->end_time);
                if ($manualTo->gt($manualFrom)) {
                    $minutes = $this->diffMinutes($manualFrom, $manualTo);
                }
            }

            if ($minutes <= 0) {
                continue;
            }

            $priorDatesByEmployee[$empId][$dateKey] = true;
        }

        foreach ($employees as $employeeId => $employee) {
            $employeeTotal = 0;
            $employeeTotalPay = 0;
            $priorCount = count(array_keys($priorDatesByEmployee[$employeeId] ?? []));
            $yearOrdinal = $priorCount;

            $dateKeys = array_keys($datesByEmployee[$employeeId] ?? []);
            sort($dateKeys);

            foreach ($dateKeys as $dateKey) {
                $date = Carbon::parse($dateKey);
                $key = $employeeId . '|' . $dateKey;

                $dayLogs = $logs->get($key);
                $manual = $manualOvertimes->get($key)?->sortByDesc('id')->first();

                $from = null;
                $to = null;
                $minutes = null;

                if ($dayLogs && $dayLogs->isNotEmpty()) {
                    $overtimeIn = $dayLogs->where('event_type', 4)->sortBy('datetime')->first();
                    $overtimeOut = $dayLogs->where('event_type', 5)->sortByDesc('datetime')->first();

                    if ($overtimeIn && $overtimeOut) {
                        $from = $overtimeIn->datetime->copy();
                        $to = $overtimeOut->datetime->copy();
                        if ($to->gt($from)) {
                            $minutes = $this->diffMinutes($from, $to);
                        }
                    }
                }

                if ($minutes === null && $manual) {
                    if ($manual->duration_minutes !== null) {
                        $minutes = max(0, (int) $manual->duration_minutes);
                    } elseif ($manual->start_time && $manual->end_time) {
                        $manualFrom = Carbon::parse($dateKey . ' ' . $manual->start_time);
                        $manualTo = Carbon::parse($dateKey . ' ' . $manual->end_time);
                        if ($manualTo->gt($manualFrom)) {
                            $minutes = $this->diffMinutes($manualFrom, $manualTo);
                        }
                    }

                    if ($from === null && $manual->start_time) {
                        $from = Carbon::parse($dateKey . ' ' . $manual->start_time);
                    }
                    if ($to === null && $manual->end_time) {
                        $to = Carbon::parse($dateKey . ' ' . $manual->end_time);
                    }
                }

                if ($minutes === null || $minutes <= 0 || $from === null || $to === null) {
                    continue;
                }

                if ($maxOvertimeMinutesPerDay > 0) {
                    $minutes = min($minutes, $maxOvertimeMinutesPerDay);
                }

                $yearOrdinal++;
                $payable = $maxOvertimeDaysPerYear <= 0 ? true : ($yearOrdinal <= $maxOvertimeDaysPerYear);

                $empType = strtoupper(trim((string) ($employee->tipe_asn ?: ($employee->type?->name))));
                $empGol = strtoupper(trim((string) ($employee->getNormalizedGolongan() ?? '')));
                $ms = $rateMap->get($empType . '|' . $empGol);
                $hourlyRate = (float) ($ms?->overtime_hourly_amount ?? 0);
                $mealRate = (float) ($ms?->amount ?? 0);

                $hours = round($minutes / 60, 2);
                $overtimePay = $payable ? ($hours * $hourlyRate) : 0.0;
                $mealPay = $payable ? $mealRate : 0.0;
                $totalDayPay = $overtimePay + $mealPay;

                $employeeTotal += $minutes;
                $employeeTotalPay += $totalDayPay;
                $totalMinutes += $minutes;
                $totalPay += $totalDayPay;

                $rows[] = [
                    'employee_id' => $employeeId,
                    'employee_name' => $employee->name,
                    'date' => $date->format('d-m-Y'),
                    'day_name' => $date->translatedFormat('l'),
                    'start' => $from->format('H:i'),
                    'end' => $to->format('H:i'),
                    'minutes' => $minutes,
                    'hours' => $hours,
                    'letter_number' => $manual?->letter_number ?? '-',
                    'hourly_rate' => $hourlyRate,
                    'meal_rate' => $mealRate,
                    'overtime_pay' => $overtimePay,
                    'meal_pay' => $mealPay,
                    'total_pay' => $totalDayPay,
                    'payable' => $payable,
                    'year_ordinal' => $yearOrdinal,
                ];
            }

            if ($employeeTotal > 0) {
                $rows[] = [
                    'employee_id' => $employeeId,
                    'employee_name' => $employee->name,
                    'date' => '',
                    'day_name' => '',
                    'start' => '',
                    'end' => '',
                    'minutes' => $employeeTotal,
                    'hours' => round($employeeTotal / 60, 2),
                    'letter_number' => 'TOTAL',
                    'hourly_rate' => null,
                    'meal_rate' => null,
                    'overtime_pay' => null,
                    'meal_pay' => null,
                    'total_pay' => $employeeTotalPay,
                    'payable' => null,
                    'year_ordinal' => null,
                ];
            }
        }

        return [$rows, $totalMinutes, $totalPay];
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
        $totalMinutes = 0;
        $totalPay = 0;

        if ($employeeId) {
            [$employee, $rows, $totalMinutes, $totalPay] = $this->buildData((int) $employeeId, $year, $month);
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

        return view('reports.overtime', compact('employees', 'employee', 'rows', 'totalMinutes', 'totalPay', 'year', 'month', 'employeeId'));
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

        [$employee, $rows, $totalMinutes, $totalPay] = $this->buildData($employeeId, $year, $month);

        $pdf = Pdf::loadView('reports.overtime_pdf', [
            'employee' => $employee,
            'rows' => $rows,
            'totalMinutes' => $totalMinutes,
            'totalPay' => $totalPay,
            'year' => $year,
            'month' => $month,
        ])->setPaper('a4', 'portrait');

        $fileName = 'laporan_lembur_' . $employee->name . '_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($fileName);
    }

    public function recap(Request $request)
    {
        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
        if (! $isAdmin && $user) {
            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId) {
                return view('reports.overtime_recap', [
                    'rows' => [],
                    'year' => $year,
                    'month' => $month,
                ]);
            }

            [$employee, $_rows, $totalMinutes, $totalPay] = $this->buildData((int) $selfEmployeeId, $year, $month);

            return view('reports.overtime_recap', [
                'rows' => [[
                    'employee_id' => (int) $selfEmployeeId,
                    'employee_name' => $employee->name,
                    'total_minutes' => $totalMinutes,
                    'total_hours' => round($totalMinutes / 60, 2),
                    'total_pay' => $totalPay,
                ]],
                'year' => $year,
                'month' => $month,
            ]);
        }

        [$detailRows] = $this->buildAllDetailData($year, $month);

        $byEmployee = [];
        foreach ($detailRows as $row) {
            if (empty($row['date'] ?? '')) {
                continue;
            }
            $employeeId = (int) ($row['employee_id'] ?? 0);
            if ($employeeId <= 0) {
                continue;
            }

            if (! isset($byEmployee[$employeeId])) {
                $byEmployee[$employeeId] = [
                    'employee_id' => $employeeId,
                    'employee_name' => (string) ($row['employee_name'] ?? ''),
                    'total_minutes' => 0,
                    'total_pay' => 0,
                ];
            }
            $byEmployee[$employeeId]['total_minutes'] += (int) ($row['minutes'] ?? 0);
            $byEmployee[$employeeId]['total_pay'] += (float) ($row['total_pay'] ?? 0);
        }

        $rows = array_values(array_map(function (array $row) {
            $row['total_hours'] = round(((int) ($row['total_minutes'] ?? 0)) / 60, 2);
            return $row;
        }, $byEmployee));

        usort($rows, function (array $a, array $b) {
            return strcmp((string) ($a['employee_name'] ?? ''), (string) ($b['employee_name'] ?? ''));
        });

        return view('reports.overtime_recap', [
            'rows' => $rows,
            'year' => $year,
            'month' => $month,
        ]);
    }

    public function recapPdf(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->email === 'kankerry@gmail.com';

        $year = (int) $request->input('year');
        $month = (int) $request->input('month');
        if (! $isAdmin && $user) {
            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId) {
                abort(403);
            }

            [$employee, $_rows, $totalMinutes, $totalPay] = $this->buildData((int) $selfEmployeeId, $year, $month);
            $rows = [[
                'employee_id' => (int) $selfEmployeeId,
                'employee_name' => $employee->name,
                'total_minutes' => $totalMinutes,
                'total_hours' => round($totalMinutes / 60, 2),
                'total_pay' => $totalPay,
            ]];
        } else {
            [$detailRows] = $this->buildAllDetailData($year, $month);

            $byEmployee = [];
            foreach ($detailRows as $row) {
                if (empty($row['date'] ?? '')) {
                    continue;
                }
                $employeeId = (int) ($row['employee_id'] ?? 0);
                if ($employeeId <= 0) {
                    continue;
                }

                if (! isset($byEmployee[$employeeId])) {
                    $byEmployee[$employeeId] = [
                        'employee_id' => $employeeId,
                        'employee_name' => (string) ($row['employee_name'] ?? ''),
                        'total_minutes' => 0,
                        'total_pay' => 0,
                    ];
                }
                $byEmployee[$employeeId]['total_minutes'] += (int) ($row['minutes'] ?? 0);
                $byEmployee[$employeeId]['total_pay'] += (float) ($row['total_pay'] ?? 0);
            }

            $rows = array_values(array_map(function (array $row) {
                $row['total_hours'] = round(((int) ($row['total_minutes'] ?? 0)) / 60, 2);
                return $row;
            }, $byEmployee));

            usort($rows, function (array $a, array $b) {
                return strcmp((string) ($a['employee_name'] ?? ''), (string) ($b['employee_name'] ?? ''));
            });
        }

        $pdf = Pdf::loadView('reports.overtime_recap_pdf', [
            'rows' => $rows,
            'year' => $year,
            'month' => $month,
        ])->setPaper('a4', 'portrait');

        $fileName = 'rekap_lembur_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($fileName);
    }

    protected function buildData(int $employeeId, int $year, int $month): array
    {
        $employee = Employee::with('type')->findOrFail($employeeId);

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();
        $yearStart = Carbon::create($year, 1, 1)->startOfDay();
        $prevMonthEnd = $start->copy()->subDay()->endOfDay();

        $settings = Setting::whereIn('key', ['max_overtime_minutes_per_day', 'max_overtime_days_per_year'])->get()->keyBy('key');
        $maxOvertimeMinutesPerDay = (int) ($settings->get('max_overtime_minutes_per_day')?->value ?? 180);
        $maxOvertimeDaysPerYear = (int) ($settings->get('max_overtime_days_per_year')?->value ?? 18);

        $mealSettings = MealAllowanceSetting::all();
        $rateMap = $mealSettings->mapWithKeys(function (MealAllowanceSetting $ms) {
            $type = strtoupper(trim((string) ($ms->tipe_asn ?? '')));
            $gol = strtoupper(trim((string) ($ms->golongan ?? '')));
            return [$type . '|' . $gol => $ms];
        });

        $logs = FingerprintLog::where('employee_id', $employeeId)
            ->whereBetween('datetime', [$start, $end])
            ->whereIn('event_type', [4, 5])
            ->orderBy('datetime')
            ->get()
            ->groupBy(fn (FingerprintLog $log) => $log->datetime->toDateString());

        $manualOvertimes = EmployeeOvertime::where('employee_id', $employeeId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (EmployeeOvertime $o) => $o->date?->toDateString() ?? (string) $o->date);

        $priorLogs = collect();
        $priorManualOvertimes = collect();
        if ($prevMonthEnd->gte($yearStart)) {
            $priorLogs = FingerprintLog::where('employee_id', $employeeId)
                ->whereBetween('datetime', [$yearStart, $prevMonthEnd])
                ->whereIn('event_type', [4, 5])
                ->orderBy('datetime')
                ->get()
                ->groupBy(fn (FingerprintLog $log) => $log->datetime->toDateString());

            $priorManualOvertimes = EmployeeOvertime::where('employee_id', $employeeId)
                ->whereBetween('date', [$yearStart->toDateString(), $prevMonthEnd->toDateString()])
                ->get()
                ->keyBy(fn (EmployeeOvertime $o) => $o->date?->toDateString() ?? (string) $o->date);
        }

        $priorValid = [];
        foreach ($priorLogs as $dateKey => $items) {
            $overtimeIn = $items->where('event_type', 4)->sortBy('datetime')->first();
            $overtimeOut = $items->where('event_type', 5)->sortByDesc('datetime')->first();
            if (! $overtimeIn || ! $overtimeOut) {
                continue;
            }
            $from = $overtimeIn->datetime->copy();
            $to = $overtimeOut->datetime->copy();
            if (! $to->gt($from)) {
                continue;
            }
            $minutes = $this->diffMinutes($from, $to);
            if ($minutes <= 0) {
                continue;
            }
            $priorValid[$dateKey] = true;
        }
        foreach ($priorManualOvertimes as $dateKey => $manual) {
            if (! $manual) {
                continue;
            }
            $minutes = 0;
            if ($manual->duration_minutes !== null) {
                $minutes = max(0, (int) $manual->duration_minutes);
            } elseif ($manual->start_time && $manual->end_time) {
                $manualFrom = Carbon::parse($dateKey . ' ' . $manual->start_time);
                $manualTo = Carbon::parse($dateKey . ' ' . $manual->end_time);
                if ($manualTo->gt($manualFrom)) {
                    $minutes = $this->diffMinutes($manualFrom, $manualTo);
                }
            }
            if ($minutes <= 0) {
                continue;
            }
            $priorValid[$dateKey] = true;
        }
        $yearOrdinal = count($priorValid);

        $dateKeys = array_unique(array_merge($logs->keys()->all(), $manualOvertimes->keys()->all()));
        sort($dateKeys);

        $rows = [];
        $totalMinutes = 0;
        $totalPay = 0;

        $empType = strtoupper(trim((string) ($employee->tipe_asn ?: ($employee->type?->name))));
        $empGol = strtoupper(trim((string) ($employee->getNormalizedGolongan() ?? '')));
        $ms = $rateMap->get($empType . '|' . $empGol);
        $hourlyRate = (float) ($ms?->overtime_hourly_amount ?? 0);
        $mealRate = (float) ($ms?->amount ?? 0);

        foreach ($dateKeys as $dateKey) {
            $date = Carbon::parse($dateKey);
            $items = $logs->get($dateKey);
            $manual = $manualOvertimes->get($dateKey);

            $from = null;
            $to = null;
            $minutes = null;

            if ($items && $items->isNotEmpty()) {
                $overtimeIn = $items->where('event_type', 4)->sortBy('datetime')->first();
                $overtimeOut = $items->where('event_type', 5)->sortByDesc('datetime')->first();

                if ($overtimeIn && $overtimeOut) {
                    $from = $overtimeIn->datetime->copy();
                    $to = $overtimeOut->datetime->copy();
                    if ($to->gt($from)) {
                        $minutes = $this->diffMinutes($from, $to);
                    }
                }
            }

            if ($minutes === null && $manual) {
                if ($manual->duration_minutes !== null) {
                    $minutes = max(0, (int) $manual->duration_minutes);
                } elseif ($manual->start_time && $manual->end_time) {
                    $manualFrom = Carbon::parse($dateKey . ' ' . $manual->start_time);
                    $manualTo = Carbon::parse($dateKey . ' ' . $manual->end_time);
                    if ($manualTo->gt($manualFrom)) {
                        $minutes = $this->diffMinutes($manualFrom, $manualTo);
                    }
                }

                if ($from === null && $manual->start_time) {
                    $from = Carbon::parse($dateKey . ' ' . $manual->start_time);
                }
                if ($to === null && $manual->end_time) {
                    $to = Carbon::parse($dateKey . ' ' . $manual->end_time);
                }
            }

            if ($minutes === null || $minutes <= 0 || $from === null || $to === null) {
                continue;
            }

            if ($maxOvertimeMinutesPerDay > 0) {
                $minutes = min($minutes, $maxOvertimeMinutesPerDay);
            }

            $yearOrdinal++;
            $payable = $maxOvertimeDaysPerYear <= 0 ? true : ($yearOrdinal <= $maxOvertimeDaysPerYear);

            $hours = round($minutes / 60, 2);
            $overtimePay = $payable ? ($hours * $hourlyRate) : 0.0;
            $mealPay = $payable ? $mealRate : 0.0;
            $totalDayPay = $overtimePay + $mealPay;

            $totalMinutes += $minutes;
            $totalPay += $totalDayPay;

            $rows[] = [
                'date' => $date->format('d-m-Y'),
                'day_name' => $date->translatedFormat('l'),
                'start' => $from->format('H:i'),
                'end' => $to->format('H:i'),
                'minutes' => $minutes,
                'hours' => $hours,
                'letter_number' => $manual?->letter_number ?? '-',
                'hourly_rate' => $hourlyRate,
                'meal_rate' => $mealRate,
                'overtime_pay' => $overtimePay,
                'meal_pay' => $mealPay,
                'total_pay' => $totalDayPay,
                'payable' => $payable,
                'year_ordinal' => $yearOrdinal,
            ];
        }

        return [$employee, $rows, max(0, $totalMinutes), $totalPay];
    }

    public function detailAll(Request $request)
    {
        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);

        [$rows, $totalMinutes, $totalPay] = $this->buildAllDetailData($year, $month);

        return view('reports.overtime_detail_all', [
            'rows' => $rows,
            'totalMinutes' => $totalMinutes,
            'totalPay' => $totalPay,
            'year' => $year,
            'month' => $month,
        ]);
    }

    public function detailAllPdf(Request $request)
    {
        $year = (int) $request->input('year');
        $month = (int) $request->input('month');

        [$rows, $totalMinutes, $totalPay] = $this->buildAllDetailData($year, $month);

        $pdf = Pdf::loadView('reports.overtime_detail_all_pdf', [
            'rows' => $rows,
            'totalMinutes' => $totalMinutes,
            'totalPay' => $totalPay,
            'year' => $year,
            'month' => $month,
        ])->setPaper('a4', 'landscape');

        $fileName = 'laporan_lembur_semua_pegawai_detail_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($fileName);
    }
}
