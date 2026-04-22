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

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->startOfDay();

        $employees = Employee::where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        $employeeIds = $employees->pluck('id')->all();

        $holidays = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (Holiday $holiday) => $holiday->date->toDateString());

        $schedules = EmployeeSchedule::whereIn('employee_id', $employeeIds)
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

        $matrix = [];
        foreach ($employees as $employee) {
            foreach ($dateKeys as $dateKey) {
                $existing = $scheduleMap[$employee->id][$dateKey] ?? null;
                if ($existing) {
                    $matrix[$employee->id][$dateKey] = $existing->status === 'off'
                        ? 'LIBUR'
                        : ($existing->is_wfh ? 'WFH' : 'WFO');
                    continue;
                }

                $date = Carbon::parse($dateKey);
                $isWeekend = in_array($date->dayOfWeekIso, [6, 7], true);
                $isHoliday = $holidays->has($dateKey);

                if ($isWeekend || $isHoliday) {
                    $matrix[$employee->id][$dateKey] = 'LIBUR';
                } elseif ($date->dayOfWeekIso === 5) {
                    $matrix[$employee->id][$dateKey] = 'WFH';
                } else {
                    $matrix[$employee->id][$dateKey] = 'WFO';
                }
            }
        }

        return view('schedule.monthly', [
            'year' => $year,
            'month' => $month,
            'employees' => $employees,
            'days' => $days,
            'matrix' => $matrix,
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'schedule' => ['required', 'array'],
        ]);

        $year = (int) $data['year'];
        $month = (int) $data['month'];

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

        $defaultShiftId = WorkShift::orderBy('id')->value('id');

        $requestedEmployeeIds = array_map('intval', array_keys($data['schedule']));
        $employeeIds = Employee::where('status', 'active')
            ->whereIn('id', $requestedEmployeeIds)
            ->pluck('id')
            ->all();

        $scheduleInput = $data['schedule'];

        DB::transaction(function () use (
            $employeeIds,
            $scheduleInput,
            $validDateKeys,
            $holidays,
            $defaultShiftId
        ) {
            foreach ($employeeIds as $employeeId) {
                $perEmployee = $scheduleInput[(string) $employeeId] ?? $scheduleInput[$employeeId] ?? [];
                foreach ($validDateKeys as $dateKey => $_) {
                    $value = $perEmployee[$dateKey] ?? null;

                    if (! in_array($value, ['WFO', 'WFH', 'LIBUR'], true)) {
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
                    } else {
                        EmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employeeId, 'date' => $dateKey],
                            [
                                'shift_id' => $defaultShiftId,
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
}

