<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Holiday;
use App\Models\WorkShift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ScheduleMonthlyPageController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureAdmin();

        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);

        $data = $this->buildMatrixData($year, $month);
        $data['employees'] = $data['employees']->filter(fn ($emp) => ! $emp->isKomisioner())->values();

        return view('schedule.monthly', array_merge(['year' => $year, 'month' => $month], $data));
    }

    public function exportPdf(Request $request)
    {
        $this->ensureAdmin();

        $year = (int) $request->input('year', Carbon::now()->year);
        $month = (int) $request->input('month', Carbon::now()->month);

        $data = $this->buildMatrixData($year, $month);
        
        $data['employees'] = $data['employees']->filter(function ($emp) {
            return ! $emp->isSecurity() && ! $emp->isPramubakti();
        })->values();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('schedule.monthly_pdf', array_merge([
            'year' => $year,
            'month' => $month
        ], $data))->setPaper('a4', 'portrait');

        $fileName = 'jadwal_kerja_' . $year . '_' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($fileName);
    }

    private function buildMatrixData(int $year, int $month): array
    {
        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->startOfDay();

        $employees = Employee::with('type')
            ->where('status', 'active')
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();

        $employeeIds = $employees->pluck('id')->all();

        $shifts = WorkShift::orderBy('shift_name')->get(['id', 'shift_name', 'check_in_time', 'check_out_time']);

        $holidays = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (Holiday $holiday) => $holiday->date->toDateString());

        $schedules = EmployeeSchedule::with('shift')->whereIn('employee_id', $employeeIds)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get();

        $scheduleMap = [];
        foreach ($schedules as $schedule) {
            $scheduleMap[$schedule->employee_id][$schedule->date->toDateString()] = $schedule;
        }

        $days = [];
        $dateKeys = [];
        for ($day = 1; $day <= $end->day; $day++) {
            $date = Carbon::create($year, $month, $day)->startOfDay();
            $dateKey = $date->toDateString();
            $isWeekend = in_array($date->dayOfWeekIso, [6, 7], true);
            $isHoliday = $holidays->has($dateKey);
            $days[] = [
                'day' => $day,
                'date' => $dateKey,
                'dow' => $date->dayOfWeekIso,
                'isWeekend' => $isWeekend,
                'isHoliday' => $isHoliday,
                'holidayLabel' => $isHoliday ? ($holidays->get($dateKey)?->description ?? '') : '',
            ];
            $dateKeys[] = $dateKey;
        }

        $matrixType = [];
        $matrixShiftId = [];
        $matrixShiftLabel = [];
        foreach ($employees as $employee) {
            foreach ($dateKeys as $dateKey) {
                $existing = $scheduleMap[$employee->id][$dateKey] ?? null;
                if ($existing) {
                    if ($existing->status === 'off') {
                        $matrixType[$employee->id][$dateKey] = 'LIBUR';
                    } elseif ($existing->status === 'study_assignment') {
                        $matrixType[$employee->id][$dateKey] = 'TBL';
                    } else {
                        $matrixType[$employee->id][$dateKey] = $existing->is_wfh ? 'WFH' : 'WFO';
                    }
                    $matrixShiftId[$employee->id][$dateKey] = $existing->shift_id;
                    $matrixShiftLabel[$employee->id][$dateKey] = $existing->shift?->shift_name ?? '-';
                    continue;
                }

                $date = Carbon::parse($dateKey);
                $isWeekend = in_array($date->dayOfWeekIso, [6, 7], true);
                $isHoliday = $holidays->has($dateKey);

                if ($isWeekend || $isHoliday) {
                    $matrixType[$employee->id][$dateKey] = 'LIBUR';
                    $matrixShiftId[$employee->id][$dateKey] = null;
                    $matrixShiftLabel[$employee->id][$dateKey] = '-';
                } else {
                    $defShiftId = $this->defaultShiftIdFor($employee, $date, $shifts);
                    
                    // Default logic: Security and Pramubakti NO WFH (Always WFO on workdays)
                    $isNoWfhType = $employee->isSecurity() || $employee->isPramubakti();
                    if ($isNoWfhType) {
                        $matrixType[$employee->id][$dateKey] = 'WFO';
                    } else {
                        $matrixType[$employee->id][$dateKey] = ($date->dayOfWeekIso === 5) ? 'WFH' : 'WFO';
                    }
                    
                    $matrixShiftId[$employee->id][$dateKey] = $defShiftId;
                    $matrixShiftLabel[$employee->id][$dateKey] = $shifts->find($defShiftId)?->shift_name ?? '-';
                }
            }
        }

        return [
            'employees' => $employees,
            'days' => $days,
            'matrixType' => $matrixType,
            'matrixShiftId' => $matrixShiftId,
            'matrixShiftLabel' => $matrixShiftLabel,
            'shifts' => $shifts,
        ];
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'payload' => ['required', 'string'],
        ]);

        $year = (int) $data['year'];
        $month = (int) $data['month'];
        $payload = json_decode($data['payload'], true);

        if (!$payload) {
            return redirect()->back()->withErrors(['payload' => 'Data jadwal tidak valid atau kosong.']);
        }

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->startOfDay();

        $holidays = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (Holiday $holiday) => $holiday->date->toDateString());

        $dateKeys = [];
        for ($day = 1; $day <= $end->day; $day++) {
            $dateKeys[] = Carbon::create($year, $month, $day)->toDateString();
        }
        $validDateKeys = array_flip($dateKeys);

        $shifts = WorkShift::orderBy('shift_name')->get(['id', 'shift_name', 'check_in_time', 'check_out_time']);
        $shiftIds = $shifts->pluck('id')->all();
        $shiftIdSet = array_fill_keys($shiftIds, true);

        $requestedEmployeeIds = array_map('intval', array_keys($payload));
        $employees = Employee::with('type')
            ->where('status', 'active')
            ->whereIn('id', $requestedEmployeeIds)
            ->get(['id', 'position', 'employee_type_id']);

        DB::transaction(function () use (
            $employees,
            $payload,
            $validDateKeys,
            $holidays,
            $shifts,
            $shiftIdSet
        ) {
            foreach ($employees as $employee) {
                $employeeId = (int) $employee->id;
                $perEmployeeData = $payload[(string) $employeeId] ?? $payload[$employeeId] ?? [];
                
                foreach ($validDateKeys as $dateKey => $_) {
                    $item = $perEmployeeData[$dateKey] ?? null;
                    $value = $item['t'] ?? null;
                    $requestedShiftId = $item['s'] ?? null;

                    if (! in_array($value, ['WFO', 'WFH', 'LIBUR', 'TBL'], true)) {
                        $date = Carbon::parse($dateKey);
                        $isWeekend = in_array($date->dayOfWeekIso, [6, 7], true);
                        $isHoliday = $holidays->has($dateKey);

                        if ($isWeekend || $isHoliday) {
                            $value = 'LIBUR';
                        } elseif ($date->dayOfWeekIso === 5) {
                            $value = 'WFH';
                        } else {
                            $value = 'WFO';
                        }
                    }

                    if ($value === 'LIBUR') {
                        EmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employeeId, 'date' => $dateKey],
                            ['shift_id' => null, 'is_wfh' => false, 'status' => 'off']
                        );
                    } elseif ($value === 'TBL') {
                        EmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employeeId, 'date' => $dateKey],
                            ['shift_id' => null, 'is_wfh' => false, 'status' => 'study_assignment']
                        );
                    } else {
                        $requestedShiftId = is_string($requestedShiftId) ? (int) $requestedShiftId : (is_int($requestedShiftId) ? $requestedShiftId : null);
                        $shiftId = ($requestedShiftId !== null && isset($shiftIdSet[$requestedShiftId]))
                            ? $requestedShiftId
                            : $this->defaultShiftIdFor($employee, Carbon::parse($dateKey), $shifts);

                        EmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employeeId, 'date' => $dateKey],
                            [
                                'shift_id' => $shiftId,
                                'is_wfh' => $value === 'WFH',
                                'status' => 'workday',
                            ]
                        );
                    }
                }
            }
        });

        return redirect()
            ->route('schedule.monthly.index', ['year' => $year, 'month' => $month])
            ->with('status', 'Jadwal bulanan berhasil disimpan.');
    }

    private function ensureAdmin(): void
    {
        $user = auth()->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }
    }

    private function defaultShiftIdFor(Employee $employee, Carbon $date, $shifts): ?int
    {
        if ($shifts->isEmpty()) {
            return null;
        }

        $typeName = strtoupper((string) optional($employee->type)->name);
        $position = strtolower((string) $employee->position);

        $findByName = function (string $needle) use ($shifts): ?int {
            $needle = strtolower($needle);
            $match = $shifts->first(function ($shift) use ($needle) {
                return str_contains(strtolower((string) $shift->shift_name), $needle);
            });
            return $match?->id;
        };

        if (str_contains($position, 'satpam') || str_contains($position, 'sat security') || str_contains($position, 'security')) {
            $id = $findByName('satpam') ?? $findByName('security');
            if ($id !== null) {
                return $id;
            }
        }

        if (str_contains($position, 'pramu')) {
            $id = $findByName('pramu');
            if ($id !== null) {
                return $id;
            }
        }

        if ($typeName === 'ASN') {
            if ($date->dayOfWeekIso === 5) {
                return $findByName('jumat') ?? $findByName('asn') ?? $shifts->first()->id;
            }
            return $findByName('asn') ?? $shifts->first()->id;
        }

        return $findByName('non asn') ?? $shifts->first()->id;
    }
}
