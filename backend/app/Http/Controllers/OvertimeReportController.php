<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\FingerprintLog;
use App\Models\EmployeeOvertime;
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

        $employeeIds = $logs->keys()
            ->merge($manualOvertimes->keys())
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

        foreach ($employees as $employeeId => $employee) {
            $employeeTotal = 0;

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

                $employeeTotal += $minutes;
                $totalMinutes += $minutes;

                $rows[] = [
                    'employee_id' => $employeeId,
                    'employee_name' => $employee->name,
                    'date' => $date->format('d-m-Y'),
                    'day_name' => $date->translatedFormat('l'),
                    'start' => $from->format('H:i'),
                    'end' => $to->format('H:i'),
                    'minutes' => $minutes,
                    'hours' => round($minutes / 60, 2),
                    'letter_number' => $manual?->letter_number ?? '-',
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
                ];
            }
        }

        return [$rows, $totalMinutes];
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

        if ($employeeId) {
            [$employee, $rows, $totalMinutes] = $this->buildData((int) $employeeId, $year, $month);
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

        return view('reports.overtime', compact('employees', 'employee', 'rows', 'totalMinutes', 'year', 'month', 'employeeId'));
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

        [$employee, $rows, $totalMinutes] = $this->buildData($employeeId, $year, $month);

        $pdf = Pdf::loadView('reports.overtime_pdf', [
            'employee' => $employee,
            'rows' => $rows,
            'totalMinutes' => $totalMinutes,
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

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $query = FingerprintLog::whereBetween('datetime', [$start, $end])
            ->whereIn('event_type', [4, 5]);

        if (! $isAdmin && $user) {
            $selfEmployeeId = Employee::findIdForUser($user);

            if (! $selfEmployeeId) {
                return view('reports.overtime_recap', [
                    'rows' => [],
                    'year' => $year,
                    'month' => $month,
                ]);
            }

            $query->where('employee_id', $selfEmployeeId);
        }

        $logs = $query
            ->orderBy('datetime')
            ->get()
            ->groupBy('employee_id');

        $employees = Employee::whereIn('id', $logs->keys())
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get()
            ->keyBy('id');

        $rows = [];

        foreach ($logs as $employeeId => $items) {
            $byDate = $items->groupBy(function (FingerprintLog $log) {
                return $log->datetime->toDateString();
            });

            $totalMinutes = 0;

            foreach ($byDate as $dateKey => $dayLogs) {
                $overtimeIn = $dayLogs->where('event_type', 4)->sortBy('datetime')->first();
                $overtimeOut = $dayLogs->where('event_type', 5)->sortByDesc('datetime')->first();

                if ($overtimeIn === null || $overtimeOut === null) {
                    continue;
                }

                $from = $overtimeIn->datetime->copy();
                $to = $overtimeOut->datetime->copy();

                if ($to->lte($from)) {
                    continue;
                }

                $totalMinutes += $this->diffMinutes($from, $to);
            }

            $rows[] = [
                'employee_id' => $employeeId,
                'employee_name' => $employees[$employeeId]->name ?? '',
                'total_minutes' => $totalMinutes,
                'total_hours' => round($totalMinutes / 60, 2),
            ];
        }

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

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $query = FingerprintLog::whereBetween('datetime', [$start, $end])
            ->whereIn('event_type', [4, 5]);

        if (! $isAdmin && $user) {
            $selfEmployeeId = Employee::findIdForUser($user);

            if (! $selfEmployeeId) {
                abort(403);
            }

            $query->where('employee_id', $selfEmployeeId);
        }

        $logs = $query
            ->orderBy('datetime')
            ->get()
            ->groupBy('employee_id');

        $employees = Employee::whereIn('id', $logs->keys())->get()->keyBy('id');

        $rows = [];

        foreach ($logs as $employeeId => $items) {
            $byDate = $items->groupBy(function (FingerprintLog $log) {
                return $log->datetime->toDateString();
            });

            $totalMinutes = 0;

            foreach ($byDate as $dateKey => $dayLogs) {
                $overtimeIn = $dayLogs->where('event_type', 4)->sortBy('datetime')->first();
                $overtimeOut = $dayLogs->where('event_type', 5)->sortByDesc('datetime')->first();

                if ($overtimeIn === null || $overtimeOut === null) {
                    continue;
                }

                $from = $overtimeIn->datetime->copy();
                $to = $overtimeOut->datetime->copy();

                if ($to->lte($from)) {
                    continue;
                }

                $totalMinutes += $this->diffMinutes($from, $to);
            }

            $rows[] = [
                'employee_id' => $employeeId,
                'employee_name' => $employees[$employeeId]->name ?? '',
                'total_minutes' => $totalMinutes,
                'total_hours' => round($totalMinutes / 60, 2),
            ];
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
        $employee = Employee::findOrFail($employeeId);

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $logs = FingerprintLog::where('employee_id', $employeeId)
            ->whereBetween('datetime', [$start, $end])
            ->whereIn('event_type', [4, 5])
            ->orderBy('datetime')
            ->get()
            ->groupBy(function (FingerprintLog $log) {
                return $log->datetime->toDateString();
            });

        $manualOvertimes = EmployeeOvertime::where('employee_id', $employeeId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn($o) => $o->date->toDateString());

        $rows = [];
        $totalMinutes = 0;

        foreach ($logs as $dateKey => $items) {
            $overtimeIn = $items->where('event_type', 4)->sortBy('datetime')->first();
            $overtimeOut = $items->where('event_type', 5)->sortByDesc('datetime')->first();

            if ($overtimeIn === null || $overtimeOut === null) {
                continue;
            }

            $from = $overtimeIn->datetime->copy();
            $to = $overtimeOut->datetime->copy();

            if ($to->lte($from)) {
                continue;
            }

            $minutes = $this->diffMinutes($from, $to);
            $totalMinutes += $minutes;

            $date = Carbon::parse($dateKey);
            $manual = $manualOvertimes->get($dateKey);

            $rows[] = [
                'date' => $date->format('d-m-Y'),
                'day_name' => $date->translatedFormat('l'),
                'start' => $from->format('H:i'),
                'end' => $to->format('H:i'),
                'minutes' => $minutes,
                'hours' => round($minutes / 60, 2),
                'letter_number' => $manual?->letter_number ?? '-',
            ];
        }

        return [$employee, $rows, max(0, $totalMinutes)];
    }

    public function detailAll(Request $request)
    {
        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);

        [$rows, $totalMinutes] = $this->buildAllDetailData($year, $month);

        return view('reports.overtime_detail_all', [
            'rows' => $rows,
            'totalMinutes' => $totalMinutes,
            'year' => $year,
            'month' => $month,
        ]);
    }

    public function detailAllPdf(Request $request)
    {
        $year = (int) $request->input('year');
        $month = (int) $request->input('month');

        [$rows, $totalMinutes] = $this->buildAllDetailData($year, $month);

        $pdf = Pdf::loadView('reports.overtime_detail_all_pdf', [
            'rows' => $rows,
            'totalMinutes' => $totalMinutes,
            'year' => $year,
            'month' => $month,
        ])->setPaper('a4', 'landscape');

        $fileName = 'laporan_lembur_semua_pegawai_detail_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($fileName);
    }
}
