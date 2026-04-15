<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Holiday;
use App\Models\ScheduleTemplate;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ScheduleGeneratorService
{
    public function generate(int $templateId, array $employeeIds, string $startDate, string $endDate): void
    {
        $template = ScheduleTemplate::with('details')->findOrFail($templateId);

        $employees = Employee::whereIn('id', $employeeIds)
            ->where('status', 'active')
            ->get();

        if ($employees->isEmpty()) {
            return;
        }

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $holidays = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(function (Holiday $holiday) {
                return $holiday->date->toDateString();
            });

        $detailsByDay = $this->groupDetailsByDay($template->details);

        $current = $start->copy();

        while ($current->lte($end)) {
            $dateKey = $current->toDateString();
            $dayName = $current->format('l');
            $holiday = $holidays->get($dateKey);
            $detail = $detailsByDay->get($dayName);

            foreach ($employees as $employee) {
                $this->createOrUpdateScheduleForDate($employee, $current, $detail, $holiday !== null);
            }

            $current->addDay();
        }
    }

    protected function groupDetailsByDay(Collection $details): Collection
    {
        return $details->keyBy(function ($detail) {
            return $detail->day_of_week;
        });
    }

    protected function createOrUpdateScheduleForDate(Employee $employee, Carbon $date, $detail, bool $isHoliday): void
    {
        $schedule = EmployeeSchedule::firstOrNew([
            'employee_id' => $employee->id,
            'date' => $date->toDateString(),
        ]);

        if ($isHoliday) {
            $schedule->shift_id = null;
            $schedule->is_wfh = false;
            $schedule->status = 'off';
            $schedule->save();
            return;
        }

        if ($detail === null || $detail->is_off) {
            $schedule->shift_id = null;
            $schedule->is_wfh = false;
            $schedule->status = 'off';
            $schedule->save();
            return;
        }

        $schedule->shift_id = $detail->shift_id;
        $schedule->is_wfh = (bool) $detail->is_wfh;
        $schedule->status = 'workday';
        $schedule->save();
    }
}

