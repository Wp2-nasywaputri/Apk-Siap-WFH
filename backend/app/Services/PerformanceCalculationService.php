<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\FingerprintLog;
use App\Models\PerformanceLog;
use App\Models\Setting;
use App\Models\EmployeeSchedule;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class PerformanceCalculationService
{
    public function calculate(int $year, int $month, ?array $employeeIds = null): array
    {
        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $allowedLateMinutesSetting = Setting::firstWhere('key', 'allowed_late_compensation_minutes');
        $allowedLateMinutes = (int) ($allowedLateMinutesSetting?->value ?? 120);
        $alpaLateLimitMinutes = 120;
        $maxOvertimeMinutesPerDay = (int) Setting::firstWhere('key', 'max_overtime_minutes_per_day')?->value ?: 0;
        $penaltyLate = (float) Setting::firstWhere('key', 'penalty_percent_late')?->value ?: 0.0;
        $penaltyEarlyLeave = (float) Setting::firstWhere('key', 'penalty_percent_early_leave')?->value ?: 0.0;
        $penaltyMissingAttendance = (float) Setting::firstWhere('key', 'penalty_percent_missing_attendance')?->value ?: 0.0;
        $penaltyAlpa = (float) Setting::firstWhere('key', 'penalty_percent_alpa')?->value ?: 0.0;

        $attendanceQuery = Attendance::query()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

        if ($employeeIds !== null && $employeeIds !== []) {
            $attendanceQuery->whereIn('employee_id', $employeeIds);
        }

        $attendances = $attendanceQuery
            ->with(['employee.type'])
            ->get()
            ->groupBy('employee_id');

        $overtimeLogsQuery = FingerprintLog::query()
            ->whereBetween('datetime', [$start, $end])
            ->whereIn('event_type', [4, 5]);

        if ($employeeIds !== null && $employeeIds !== []) {
            $overtimeLogsQuery->whereIn('employee_id', $employeeIds);
        }

        $overtimeLogs = $overtimeLogsQuery
            ->orderBy('datetime')
            ->get()
            ->groupBy('employee_id');

        $results = [];

        foreach ($attendances as $employeeId => $employeeAttendances) {
            $totalLateMinutes = 0;
            $totalAbsentDays = 0;
            $totalOvertimeMinutes = 0;
            $lateCount = 0;
            $earlyLeaveCount = 0;
            $missingAttendanceCount = 0;
            $alpaCount = 0;

            $byDate = $employeeAttendances->keyBy(function (Attendance $attendance) {
                return $attendance->date->toDateString();
            });

            $schedules = EmployeeSchedule::with('shift')
                ->where('employee_id', $employeeId)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->get()
                ->keyBy('date');

            $period = CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->startOfDay());

            foreach ($period as $date) {
                $dateKey = $date->toDateString();

                $attendance = $byDate->get($dateKey);
                $schedule = $schedules->get($dateKey);
                $shift = $schedule?->shift;

                if ($schedule === null || $schedule->status === 'off') {
                    continue;
                }

                if ($attendance === null) {
                    $alpaCount++;
                    continue;
                }

                $shiftIn = Carbon::parse($dateKey . ' ' . $shift->check_in_time);
                $shiftOut = Carbon::parse($dateKey . ' ' . $shift->check_out_time);

                $scheduledMinutes = max(0, $shiftOut->diffInMinutes($shiftIn));

                if ($attendance->check_in === null || $attendance->check_out === null) {
                    $missingAttendanceCount++;
                    $totalAbsentDays++;
                    continue;
                }

                $checkIn = $attendance->check_in->copy();
                $checkOut = $attendance->check_out->copy();

                $workMinutes = max(0, $checkOut->diffInMinutes($checkIn));
                $rawLateMinutes = 0;

                if ($checkIn->gt($shiftIn)) {
                    $rawLateMinutes = $checkIn->diffInMinutes($shiftIn);
                }

                if ($rawLateMinutes > $alpaLateLimitMinutes) {
                    $alpaCount++;
                    $totalAbsentDays++;
                    continue;
                }

                $lateForDay = $rawLateMinutes;

                if ($rawLateMinutes > 0 && $rawLateMinutes <= $allowedLateMinutes && $workMinutes >= $scheduledMinutes) {
                    $lateForDay = 0;
                }

                if ($lateForDay > 0) {
                    $lateCount++;
                }

                if ($checkOut->lt($shiftOut) && $workMinutes < $scheduledMinutes) {
                    $earlyLeaveCount++;
                }

                $totalLateMinutes += $lateForDay;
            }

            $employeeOvertimeLogs = $overtimeLogs->get($employeeId) ?? collect();

            if ($employeeOvertimeLogs->isNotEmpty()) {
                $logsByDate = $employeeOvertimeLogs->groupBy(function (FingerprintLog $log) {
                    return $log->datetime->toDateString();
                });

                foreach ($logsByDate as $dateKey => $logsOfDay) {
                    $overtimeIn = $logsOfDay
                        ->where('event_type', 4)
                        ->sortBy('datetime')
                        ->first();

                    $overtimeOut = $logsOfDay
                        ->where('event_type', 5)
                        ->sortByDesc('datetime')
                        ->first();

                    if ($overtimeIn === null || $overtimeOut === null) {
                        continue;
                    }

                    $from = $overtimeIn->datetime->copy();
                    $to = $overtimeOut->datetime->copy();

                    if ($to->lte($from)) {
                        continue;
                    }

                    $rawOvertime = $to->diffInMinutes($from);

                    if ($maxOvertimeMinutesPerDay > 0) {
                        $rawOvertime = min($rawOvertime, $maxOvertimeMinutesPerDay);
                    }

                    $totalOvertimeMinutes += $rawOvertime;
                }
            }

            $performance = PerformanceLog::firstOrNew([
                'employee_id' => $employeeId,
                'month' => $month,
                'year' => $year,
            ]);

            $performance->total_late = $totalLateMinutes;
            $performance->total_absent = $totalAbsentDays;
            $performance->late_count = $lateCount;
            $performance->early_leave_count = $earlyLeaveCount;
            $performance->missing_attendance_count = $missingAttendanceCount;
            $performance->alpa_count = $alpaCount;
            $performance->overtime = max(0, (int) round($totalOvertimeMinutes));

            $firstAttendance = $employeeAttendances->first();
            $employee = $firstAttendance?->employee;

            $baseAllowance = $employee?->base_allowance ?? 0.0;

            $typeName = $employee?->type?->name;
            $isAsn = false;

            if ($typeName !== null) {
                $upper = strtoupper($typeName);
                $isAsn = $upper === 'ASN';
            }

            $baseAmount = $isAsn ? $baseAllowance : 0.0;

            $totalPenaltyPercent = ($lateCount * $penaltyLate)
                + ($earlyLeaveCount * $penaltyEarlyLeave)
                + ($missingAttendanceCount * $penaltyMissingAttendance)
                + ($alpaCount * $penaltyAlpa);

            $deduction = $baseAmount * ($totalPenaltyPercent / 100.0);
            $totalAllowance = $baseAmount - $deduction;

            $performance->deduction = $deduction;
            $performance->total_allowance = $totalAllowance;

            $performance->save();

            $results[] = [
                'employee_id' => $employeeId,
                'month' => $month,
                'year' => $year,
                'total_late_minutes' => $totalLateMinutes,
                'total_absent_days' => $totalAbsentDays,
                'total_overtime_minutes' => $totalOvertimeMinutes,
                'late_count' => $lateCount,
                'early_leave_count' => $earlyLeaveCount,
                'missing_attendance_count' => $missingAttendanceCount,
                'alpa_count' => $alpaCount,
                'penalty_percent_total' => $totalPenaltyPercent,
                'employee_type_name' => $typeName,
                'base_amount' => $baseAmount,
                'amount_type' => $isAsn ? 'tukin' : 'none',
                'base_allowance' => $baseAllowance,
                'deduction' => $performance->deduction,
                'total_allowance' => $performance->total_allowance,
            ];
        }

        return $results;
    }
}
