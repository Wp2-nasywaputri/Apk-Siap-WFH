<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\FingerprintLog;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\PerformanceLog;
use App\Models\Setting;
use App\Models\EmployeeSchedule;
use App\Models\MealAllowanceSetting;
use App\Models\WorkShift;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class PerformanceCalculationService
{
    public function calculate(int $year, int $month, ?array $employeeIds = null): array
    {
        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        // Fetch all relevant settings
        $settings = Setting::all()->keyBy('key');
        $mealAllowanceSettings = MealAllowanceSetting::all();

        $tl1Start = (int) ($settings->get('tl1_start_minutes')?->value ?: 1);
        $tl1End = (int) ($settings->get('tl1_end_minutes')?->value ?: 30);
        $tl1Penalty = (float) ($settings->get('tl1_penalty_percent')?->value ?: 0.5);

        $tl2Start = (int) ($settings->get('tl2_start_minutes')?->value ?: 31);
        $tl2End = (int) ($settings->get('tl2_end_minutes')?->value ?: 120);
        $tl2Penalty = (float) ($settings->get('tl2_penalty_percent')?->value ?: 1.25);

        $tl3Start = (int) ($settings->get('tl3_start_minutes')?->value ?: 121);
        $tl3Penalty = (float) ($settings->get('tl3_penalty_percent')?->value ?: 2.5);

        $earlyLeave0_30_Penalty = (float) ($settings->get('early_leave_0_30_penalty')?->value ?: 0.5);
        $earlyLeave31_60_Penalty = (float) ($settings->get('early_leave_31_60_penalty')?->value ?: 1.25);
        $earlyLeaveOver60_Penalty = (float) ($settings->get('early_leave_over_60_penalty')?->value ?: 2.5);

        $forgetAttendancePenalty = (float) ($settings->get('forget_attendance_penalty')?->value ?: 2.5);
        $alpaPenalty = (float) ($settings->get('alpa_penalty')?->value ?: 5.0);

        $sick8_15_Penalty = (float) ($settings->get('sick_leave_8_15_penalty')?->value ?: 10.0);
        $sick16_30_Penalty = (float) ($settings->get('sick_leave_16_30_penalty')?->value ?: 15.0);
        $sickOver30_Penalty = (float) ($settings->get('sick_leave_over_30_penalty')?->value ?: 50.0);
        $sickOver30_DailyPenalty = (float) ($settings->get('sick_leave_over_30_daily_penalty')?->value ?: 1.5);
        $unpaidLeavePenalty = (float) ($settings->get('unpaid_leave_penalty')?->value ?: 100.0);

        $maxOvertimeMinutesPerDay = (int) ($settings->get('max_overtime_minutes_per_day')?->value ?: 0);

        // Fetch attendances
        $attendanceQuery = Attendance::query()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

        if ($employeeIds !== null && $employeeIds !== []) {
            $attendanceQuery->whereIn('employee_id', $employeeIds);
        }

        $attendances = $attendanceQuery
            ->with(['employee.type'])
            ->get()
            ->groupBy('employee_id');

        // Fetch leave requests
        $leaveQuery = LeaveRequest::query()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'approved');

        if ($employeeIds !== null && $employeeIds !== []) {
            $leaveQuery->whereIn('employee_id', $employeeIds);
        }

        $leaveRequests = $leaveQuery
            ->with('type')
            ->get()
            ->groupBy('employee_id');

        // Fetch overtime logs (Fingerprint logs with event_type 4/5)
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

        $holidays = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(function (Holiday $holiday) {
                return $holiday->date->toDateString();
            });

        $workShifts = WorkShift::orderBy('shift_name')->get(['id', 'shift_name', 'check_in_time', 'check_out_time']);
        $shiftNameMap = $workShifts->mapWithKeys(function (WorkShift $s) {
            return [$s->id => strtolower(trim((string) $s->shift_name))];
        });

        $results = [];

        // Fetch all employees in the period if we want to calculate everyone
        $employeesQuery = Employee::query();
        if ($employeeIds !== null && $employeeIds !== []) {
            $employeesQuery->whereIn('id', $employeeIds);
        }
        $employeesQuery->whereDoesntHave('type', function ($q) {
            $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
        });
        $employees = $employeesQuery->with(['type', 'studyAssignments'])->get();

        foreach ($employees as $employee) {
            $employeeId = $employee->id;
            $employeeAttendances = $attendances->get($employeeId) ?? collect();
            $employeeLeaves = $leaveRequests->get($employeeId) ?? collect();

            $totalLateMinutes = 0;
            $totalAbsentDays = 0;
            $totalOvertimeMinutes = 0;
            
            $tl1_total_penalty = 0;
            $tl2_total_penalty = 0;
            $tl3_total_penalty = 0;
            $early_leave_0_30_total_penalty = 0;
            $early_leave_31_60_total_penalty = 0;
            $early_leave_over_60_total_penalty = 0;
            $forget_penalty = 0;
            $alpa_total_penalty = 0;
            $sick_total_penalty = 0;
            $unpaid_total_penalty = 0;
            $study_assignment_total_penalty = 0;
            $totalMealDeduction = 0;

            $lateCount = 0;
            $earlyLeaveCount = 0;
            $missingAttendanceCount = 0;
            $alpaCount = 0;

            $byDateAttendance = $employeeAttendances->keyBy(function (Attendance $attendance) {
                return $attendance->date->toDateString();
            });

            $byDateLeave = $employeeLeaves->keyBy(function (LeaveRequest $leave) {
                return $leave->date->toDateString();
            });

            $schedules = EmployeeSchedule::with('shift')
                ->where('employee_id', $employeeId)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->get()
                ->keyBy('date');

            $period = CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->startOfDay());

            $pickShiftId = function (Employee $employee, Carbon $date) use ($workShifts, $shiftNameMap): ?int {
                if ($workShifts->isEmpty()) {
                    return null;
                }
                $dow = (int) $date->dayOfWeekIso;
                $findId = function (callable $predicate) use ($workShifts, $shiftNameMap): ?int {
                    foreach ($workShifts as $s) {
                        $name = $shiftNameMap[$s->id] ?? '';
                        if ($predicate($name)) {
                            return (int) $s->id;
                        }
                    }
                    return null;
                };

                if ($employee->isSecurity()) {
                    return $findId(fn (string $name) => str_contains($name, 'pengamanan') || str_contains($name, 'satuan pengamanan') || str_contains($name, 'security'))
                        ?? (int) $workShifts->first()->id;
                }
                if ($employee->isPramubakti()) {
                    return $findId(fn (string $name) => str_contains($name, 'pramubakti'))
                        ?? (int) $workShifts->first()->id;
                }

                $typeName = strtoupper((string) optional($employee->type)->name);
                if ($typeName === 'ASN') {
                    if ($dow === 5) {
                        return $findId(fn (string $name) => str_contains($name, 'jumat') || str_contains($name, "jum'at"))
                            ?? $findId(fn (string $name) => str_contains($name, 'normal') && str_contains($name, 'asn'))
                            ?? $findId(fn (string $name) => str_contains($name, 'asn') && ! str_contains($name, 'non'));
                    }
                    return $findId(fn (string $name) => str_contains($name, 'normal') && str_contains($name, 'asn'))
                        ?? $findId(fn (string $name) => str_contains($name, 'asn') && ! str_contains($name, 'non') && ! str_contains($name, 'jumat') && ! str_contains($name, "jum'at"));
                }

                return $findId(fn (string $name) => str_contains($name, 'non asn')) ?? (int) $workShifts->first()->id;
            };

            $existingScheduleKeys = $schedules->keys()->map(fn ($d) => (string) $d)->flip();
            $nowTs = Carbon::now();
            $upsertRows = [];

            foreach ($period as $date) {
                $dateKey = $date->toDateString();
                if ($existingScheduleKeys->has($dateKey)) {
                    $sch = $schedules->get($dateKey);
                    if ($sch && $sch->status === 'workday' && $sch->shift_id === null) {
                        $upsertRows[] = [
                            'employee_id' => $employeeId,
                            'date' => $dateKey,
                            'shift_id' => $pickShiftId($employee, $date),
                            'is_wfh' => (bool) $sch->is_wfh,
                            'status' => (string) $sch->status,
                            'created_at' => $sch->created_at ?? $nowTs,
                            'updated_at' => $nowTs,
                        ];
                    }
                    continue;
                }

                $isWeekend = in_array((int) $date->dayOfWeekIso, [6, 7], true);
                $isHoliday = $holidays->has($dateKey);
                $typeName = strtoupper((string) optional($employee->type)->name);

                if ($employee->isSecurity()) {
                    $defaultType = in_array((int) $date->dayOfWeekIso, [6, 7], true) ? 'LIBUR' : 'WFO';
                } elseif ($employee->isPramubakti()) {
                    $defaultType = (int) $date->dayOfWeekIso === 7 ? 'LIBUR' : 'WFO';
                } elseif ($isWeekend || $isHoliday) {
                    $defaultType = 'LIBUR';
                } elseif ($typeName === 'ASN') {
                    $defaultType = (int) $date->dayOfWeekIso === 5 ? 'WFH' : 'WFO';
                } else {
                    $defaultType = 'WFO';
                }

                if ($defaultType === 'LIBUR') {
                    $upsertRows[] = [
                        'employee_id' => $employeeId,
                        'date' => $dateKey,
                        'shift_id' => null,
                        'is_wfh' => false,
                        'status' => 'off',
                        'created_at' => $nowTs,
                        'updated_at' => $nowTs,
                    ];
                } else {
                    $upsertRows[] = [
                        'employee_id' => $employeeId,
                        'date' => $dateKey,
                        'shift_id' => $pickShiftId($employee, $date),
                        'is_wfh' => $defaultType === 'WFH',
                        'status' => 'workday',
                        'created_at' => $nowTs,
                        'updated_at' => $nowTs,
                    ];
                }
            }

            if ($upsertRows !== []) {
                DB::table('employee_schedules')->upsert(
                    $upsertRows,
                    ['employee_id', 'date'],
                    ['shift_id', 'is_wfh', 'status', 'updated_at']
                );
                $schedules = EmployeeSchedule::with('shift')
                    ->where('employee_id', $employeeId)
                    ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                    ->get()
                    ->keyBy('date');
            }

            $sickDaysInMonth = 0;
            $isMiscarriage = false;

            // Determine meal allowance setting for this employee
            $empType = $employee->tipe_asn ?: ($employee->type?->name); // PNS, PPPK, NON ASN
            $empGol = $employee->getNormalizedGolongan();
            
            $mealSetting = $mealAllowanceSettings->filter(function($ms) use ($empType, $empGol) {
                return strtoupper($ms->tipe_asn) === strtoupper($empType) && strtoupper($ms->golongan) === strtoupper($empGol);
            })->first();
            
            $deductibleStatuses = $mealSetting ? ($mealSetting->deductible_statuses ?? []) : [];
            $mealDeductionAmount = $mealSetting ? $mealSetting->amount : 0;
            
            // Check for Study Assignment Penalty
            $studyAssignment = $employee->studyAssignments
                ->where('start_date', '<=', $end->toDateString())
                ->where(function($q) use ($start) {
                    return $q->whereNull('end_date') || $q->where('end_date', '>=', $start->toDateString());
                })
                ->sortByDesc('start_date')
                ->first();

            if ($studyAssignment) {
                $assignmentStart = $studyAssignment->start_date->copy()->startOfMonth();
                $calculationMonthStart = $start->copy()->startOfMonth();
                
                // Diff in months: Month 1 to 6 = 0%, Month 7+ = 10%
                $monthsElapsed = $assignmentStart->diffInMonths($calculationMonthStart);
                
                if ($monthsElapsed >= 6) {
                    $study_assignment_total_penalty = 10.0;
                }
            }

            // Count sick days for tiered penalty
            foreach ($employeeLeaves as $leave) {
                if ($leave->type?->name === 'Sakit') {
                    $sickDaysInMonth++;
                }
                if ($leave->type?->name === 'Sakit Karena Keguguran') {
                    $isMiscarriage = true;
                }
            }

            foreach ($period as $date) {
                $dateKey = $date->toDateString();
                $attendance = $byDateAttendance->get($dateKey);
                $leave = $byDateLeave->get($dateKey);
                $schedule = $schedules->get($dateKey);
                $shift = $schedule?->shift;

                if ($schedule === null || $schedule->status === 'off') {
                    continue;
                }

                if ($schedule->status === 'study_assignment') {
                    continue;
                }

                if ($shift === null) {
                    continue;
                }

                // Handle Leave first (hanya leave yang benar-benar menggantikan kehadiran)
                if ($leave) {
                    $leaveTypeName = trim((string) ($leave->type?->name ?? ''));
                    $leaveTypeUpper = strtoupper($leaveTypeName);

                    $isRealLeave = false;
                    if ($leaveTypeUpper !== '') {
                        $isRealLeave = str_contains($leaveTypeUpper, 'DINAS')
                            || str_contains($leaveTypeUpper, 'IZIN')
                            || str_contains($leaveTypeUpper, 'SAKIT')
                            || str_contains($leaveTypeUpper, 'CUTI')
                            || str_contains($leaveTypeUpper, 'TANPA')
                            || str_contains($leaveTypeUpper, 'MANGKIR')
                            || str_contains($leaveTypeUpper, 'MASUK TERLAMBAT')
                            || str_contains($leaveTypeUpper, 'PULANG CEPAT');
                    }

                    if ($isRealLeave) {
                        if ($leaveTypeName === 'Cuti di Luar Tanggungan Negara') {
                            $unpaid_total_penalty += $unpaidLeavePenalty;
                        } elseif ($leaveTypeName === 'Sakit' && !$isMiscarriage) {
                            // handled after loop
                        } elseif ($leaveTypeName === 'Tanpa Keterangan' || $leaveTypeName === 'Mangkir Absen') {
                            $alpaCount++;
                            $alpa_total_penalty += $alpaPenalty;
                        }

                        $leaveStatusMap = [
                            'Dinas Luar' => 'DL',
                            'Sakit' => 'SAKIT',
                            'Izin' => 'IZIN',
                            'Cuti' => 'CUTI',
                            'Tanpa Keterangan' => 'ALPA',
                            'Mangkir Absen' => 'ALPA',
                        ];
                        $statusKey = $leaveStatusMap[$leaveTypeName] ?? null;
                        if ($statusKey && in_array($statusKey, $deductibleStatuses)) {
                            $totalMealDeduction += $mealDeductionAmount;
                        }

                        continue;
                    }
                }

                // If no leave and no attendance, it's ALPA
                if ($attendance === null) {
                    $alpaCount++;
                    $alpa_total_penalty += $alpaPenalty;
                    $totalAbsentDays++;

                    if (in_array('ALPA', $deductibleStatuses)) {
                        $totalMealDeduction += $mealDeductionAmount;
                    }
                    continue;
                }

                // Logic for "Tidak Terbaca Sistem" correction
                $isSystemUnread = $attendance->correction_status === 'verified' && $attendance->correction_verified;

                $shiftIn = Carbon::parse($dateKey . ' ' . $shift->check_in_time);
                $shiftOut = Carbon::parse($dateKey . ' ' . $shift->check_out_time);
                if ($shiftOut->lte($shiftIn)) {
                    $shiftOut->addDay();
                }

                $scheduledSeconds = $shiftOut->getTimestamp() - $shiftIn->getTimestamp();
                $scheduledMinutes = max(0, $scheduledSeconds > 0 ? intdiv($scheduledSeconds, 60) : 0);

                // Handle missing check-in or check-out
                if ($attendance->check_in === null || $attendance->check_out === null) {
                    $missingAttendanceCount++;
                    $forget_penalty += $forgetAttendancePenalty;
                    $totalAbsentDays++;

                    if ($attendance->check_in === null && in_array('TIDAK ABSEN MASUK', $deductibleStatuses)) {
                        $totalMealDeduction += $mealDeductionAmount;
                    }
                    if ($attendance->check_out === null && in_array('TIDAK ABSEN PULANG', $deductibleStatuses)) {
                        $totalMealDeduction += $mealDeductionAmount;
                    }

                    continue;
                }

                $checkIn = $attendance->check_in->copy();
                $checkOut = $attendance->check_out->copy();

                $inAt = Carbon::parse($dateKey . ' ' . $checkIn->format('H:i:s'));
                $outAt = Carbon::parse($dateKey . ' ' . $checkOut->format('H:i:s'));
                if ($outAt->lte($inAt)) {
                    $outAt->addDay();
                }
                $workSeconds = $outAt->getTimestamp() - $inAt->getTimestamp();
                $workMinutes = max(0, $workSeconds > 0 ? intdiv($workSeconds, 60) : 0);
                $requiredWorkMinutes = $scheduledMinutes;
                $rawLateMinutes = max(0, $requiredWorkMinutes - $workMinutes);

                $extraMinutes = max(0, $checkOut->diffInMinutes($shiftOut));

                // Late Penalty Logic for ASN (durasi-based)
                if ($rawLateMinutes > 0) {
                    if ($rawLateMinutes >= $tl3Start) {
                        $tl3_total_penalty += $tl3Penalty;
                        $lateCount++;
                    } elseif ($rawLateMinutes >= $tl2Start && $rawLateMinutes <= $tl2End) {
                        $tl2_total_penalty += $tl2Penalty;
                        $lateCount++;
                    } elseif ($rawLateMinutes >= $tl1Start && $rawLateMinutes <= $tl1End) {
                        $tl1_total_penalty += $tl1Penalty;
                        $lateCount++;
                    } elseif ($rawLateMinutes >= $tl2Start) {
                        $tl2_total_penalty += $tl2Penalty;
                        $lateCount++;
                    } elseif ($rawLateMinutes >= $tl1Start) {
                        $tl1_total_penalty += $tl1Penalty;
                        $lateCount++;
                    }
                }

                // Early Leave Penalty Logic
                if ($outAt->lt($shiftOut)) {
                    $earlySeconds = $shiftOut->getTimestamp() - $outAt->getTimestamp();
                    $earlyMinutes = $earlySeconds > 0 ? intdiv($earlySeconds, 60) : 0;
                    if ($earlyMinutes > 60) {
                        $early_leave_over_60_total_penalty += $earlyLeaveOver60_Penalty;
                        $earlyLeaveCount++;
                    } elseif ($earlyMinutes >= 31) {
                        $early_leave_31_60_total_penalty += $earlyLeave31_60_Penalty;
                        $earlyLeaveCount++;
                    } elseif ($earlyMinutes > 0) {
                        $early_leave_0_30_total_penalty += $earlyLeave0_30_Penalty;
                        $earlyLeaveCount++;
                    }
                }

                $totalLateMinutes += $rawLateMinutes;
            }

            // Sick Leave Tiered Penalty Logic
            if ($sickDaysInMonth > 0 && !$isMiscarriage) {
                if ($sickDaysInMonth > 30) {
                    $sick_total_penalty = $sickOver30_Penalty;
                    $extraSickDays = $sickDaysInMonth - 30;
                    $fiveDayBlocks = floor($extraSickDays / 5);
                    $sick_total_penalty += ($fiveDayBlocks * $sickOver30_DailyPenalty);
                } elseif ($sickDaysInMonth >= 16) {
                    $sick_total_penalty = $sick16_30_Penalty;
                } elseif ($sickDaysInMonth >= 8) {
                    $sick_total_penalty = $sick8_15_Penalty;
                }
            }

            // Calculate Overtime
            $employeeOvertimeLogs = $overtimeLogs->get($employeeId) ?? collect();
            if ($employeeOvertimeLogs->isNotEmpty()) {
                $logsByDate = $employeeOvertimeLogs->groupBy(function (FingerprintLog $log) {
                    return $log->datetime->toDateString();
                });

                foreach ($logsByDate as $dateKey => $logsOfDay) {
                    $overtimeIn = $logsOfDay->where('event_type', 4)->sortBy('datetime')->first();
                    $overtimeOut = $logsOfDay->where('event_type', 5)->sortByDesc('datetime')->first();

                    if ($overtimeIn && $overtimeOut) {
                        $from = $overtimeIn->datetime->copy();
                        $to = $overtimeOut->datetime->copy();
                        if ($to->gt($from)) {
                            $seconds = $to->getTimestamp() - $from->getTimestamp();
                            $rawOvertime = $seconds > 0 ? intdiv($seconds, 60) : 0;
                            if ($maxOvertimeMinutesPerDay > 0) {
                                $rawOvertime = min($rawOvertime, $maxOvertimeMinutesPerDay);
                            }
                            $totalOvertimeMinutes += $rawOvertime;
                        }
                    }
                }
            }

            // Save to PerformanceLog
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

            $performance->tl1_penalty = $tl1_total_penalty;
            $performance->tl2_penalty = $tl2_total_penalty;
            $performance->tl3_penalty = $tl3_total_penalty;
            
            $performance->early_leave_0_30_penalty = $early_leave_0_30_total_penalty;
            $performance->early_leave_31_60_penalty = $early_leave_31_60_total_penalty;
            $performance->early_leave_over_60_penalty = $early_leave_over_60_total_penalty;
            
            $performance->forget_attendance_penalty = $forget_penalty;
            $performance->alpa_penalty = $alpa_total_penalty;
            $performance->sick_leave_8_15_penalty = ($sickDaysInMonth >= 8 && $sickDaysInMonth <= 15) ? $sick_total_penalty : 0;
            $performance->sick_leave_16_30_penalty = ($sickDaysInMonth >= 16 && $sickDaysInMonth <= 30) ? $sick_total_penalty : 0;
            $performance->sick_leave_over_30_penalty = ($sickDaysInMonth > 30) ? $sick_total_penalty : 0;
            $performance->unpaid_leave_penalty = $unpaid_total_penalty;
            $performance->study_assignment_penalty = $study_assignment_total_penalty;
            $performance->total_meal_deduction = $totalMealDeduction;

            $totalPenaltyPercent = $tl1_total_penalty + $tl2_total_penalty + $tl3_total_penalty + 
                                  $early_leave_0_30_total_penalty + $early_leave_31_60_total_penalty + $early_leave_over_60_total_penalty +
                                  $forget_penalty + $alpa_total_penalty + 
                                  $sick_total_penalty + $unpaid_total_penalty + $study_assignment_total_penalty;

            $baseAllowance = $employee->base_allowance ?? 0.0;
            $typeName = $employee->type?->name;
            $isAsn = (strtoupper($typeName ?? '') === 'ASN');
            $baseAmount = $isAsn ? $baseAllowance : 0.0;

            // Meal Allowance: Count actual presence (days where they have check_in)
            // excluding those that fall into deductible statuses
            $actualPresenceDays = $employeeAttendances->whereNotNull('check_in')->count();
            // Total meal allowance = presence days * meal rate per day
            $mealAllowanceTotal = $actualPresenceDays * $mealDeductionAmount;
            
            // Re-calculate meal deduction based on specific days they were supposed to be present but weren't
            // This logic might need refinement depending on if mealDeductionAmount is "per day" or "total"
            // If mealDeductionAmount is "per day", then totalMealDeduction already calculated in loop is correct.

            $deduction = $baseAmount * ($totalPenaltyPercent / 100.0);
            $totalAllowance = $baseAmount + $mealAllowanceTotal - $deduction;

            $performance->deduction = $deduction;
            $performance->total_allowance = $totalAllowance;
            $performance->save();

            $results[] = [
                'employee_id' => $employeeId,
                'employee_name' => $employee->name,
                'employee_type_name' => $typeName,
                'month' => $month,
                'year' => $year,
                'late_count' => $lateCount,
                'early_leave_count' => $earlyLeaveCount,
                'missing_attendance_count' => $missingAttendanceCount,
                'alpa_count' => $alpaCount,
                'total_late_minutes' => $totalLateMinutes,
                'total_absent_days' => $totalAbsentDays,
                'total_overtime_minutes' => $totalOvertimeMinutes,
                'base_amount' => $baseAmount,
                'meal_allowance' => $mealAllowanceTotal,
                'deduction' => $deduction,
                'meal_deduction' => $totalMealDeduction,
                'total_allowance' => $totalAllowance,
                'penalty_percent_total' => $totalPenaltyPercent,
                'penalty_breakdown' => [
                    'tl1' => $tl1_total_penalty,
                    'tl2' => $tl2_total_penalty,
                    'tl3' => $tl3_total_penalty,
                    'early_leave' => $early_leave_0_30_total_penalty + $early_leave_31_60_total_penalty + $early_leave_over_60_total_penalty,
                    'forget' => $forget_penalty,
                    'alpa' => $alpa_total_penalty,
                    'sick' => $sick_total_penalty,
                    'unpaid' => $unpaid_total_penalty,
                    'study_assignment' => $study_assignment_total_penalty,
                    'meal_deduction' => $totalMealDeduction,
                ]
            ];
        }

        return $results;
    }

    public function debugDay(int $employeeId, string $dateKey): array
    {
        $employee = Employee::with('type')->findOrFail($employeeId);

        $settings = Setting::all()->keyBy('key');

        $tl1Start = (int) ($settings->get('tl1_start_minutes')?->value ?: 1);
        $tl1End = (int) ($settings->get('tl1_end_minutes')?->value ?: 30);
        $tl2Start = (int) ($settings->get('tl2_start_minutes')?->value ?: 31);
        $tl2End = (int) ($settings->get('tl2_end_minutes')?->value ?: 120);
        $tl3Start = (int) ($settings->get('tl3_start_minutes')?->value ?: 121);

        $schedule = EmployeeSchedule::with('shift')
            ->where('employee_id', $employeeId)
            ->where('date', $dateKey)
            ->first();

        $attendance = Attendance::where('employee_id', $employeeId)
            ->where('date', $dateKey)
            ->first();

        $leave = LeaveRequest::with('type')
            ->where('employee_id', $employeeId)
            ->where('date', $dateKey)
            ->where('status', 'approved')
            ->first();

        $holiday = Holiday::where('date', $dateKey)->first();

        $shift = $schedule?->shift;
        $shiftIn = null;
        $shiftOut = null;
        $scheduledMinutes = null;

        if ($shift) {
            $shiftIn = Carbon::parse($dateKey . ' ' . $shift->check_in_time);
            $shiftOut = Carbon::parse($dateKey . ' ' . $shift->check_out_time);
            if ($shiftOut->lte($shiftIn)) {
                $shiftOut->addDay();
            }
            $scheduledSeconds = $shiftOut->getTimestamp() - $shiftIn->getTimestamp();
            $scheduledMinutes = max(0, $scheduledSeconds > 0 ? intdiv($scheduledSeconds, 60) : 0);
        }

        $checkIn = $attendance?->check_in;
        $checkOut = $attendance?->check_out;

        $inAt = null;
        $outAt = null;
        $workMinutes = null;
        $rawLateMinutes = null;

        if ($checkIn && $checkOut) {
            $inAt = Carbon::parse($dateKey . ' ' . $checkIn->format('H:i:s'));
            $outAt = Carbon::parse($dateKey . ' ' . $checkOut->format('H:i:s'));
            if ($outAt->lte($inAt)) {
                $outAt->addDay();
            }
            $workSeconds = $outAt->getTimestamp() - $inAt->getTimestamp();
            $workMinutes = max(0, $workSeconds > 0 ? intdiv($workSeconds, 60) : 0);
        }

        if ($scheduledMinutes !== null && $workMinutes !== null) {
            $rawLateMinutes = max(0, $scheduledMinutes - $workMinutes);
        }

        $tier = null;
        if ($rawLateMinutes !== null && $rawLateMinutes > 0) {
            if ($rawLateMinutes >= $tl3Start) {
                $tier = 'TL3';
            } elseif ($rawLateMinutes >= $tl2Start && $rawLateMinutes <= $tl2End) {
                $tier = 'TL2';
            } elseif ($rawLateMinutes >= $tl1Start && $rawLateMinutes <= $tl1End) {
                $tier = 'TL1';
            } elseif ($rawLateMinutes >= $tl2Start) {
                $tier = 'TL2';
            } else {
                $tier = 'TL1';
            }
        }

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

        return [
            'runtime' => [
                'php_version' => PHP_VERSION,
                'carbon_class' => Carbon::class,
            ],
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'type' => $employee->type?->name,
            ],
            'date' => $dateKey,
            'holiday' => $holiday ? ['id' => $holiday->id, 'description' => $holiday->description] : null,
            'schedule' => $schedule ? [
                'id' => $schedule->id,
                'status' => $schedule->status,
                'is_wfh' => (bool) $schedule->is_wfh,
                'shift_id' => $schedule->shift_id,
                'shift_name' => $shift?->shift_name,
            ] : null,
            'attendance' => $attendance ? [
                'id' => $attendance->id,
                'check_in' => $checkIn?->toDateTimeString(),
                'check_out' => $checkOut?->toDateTimeString(),
                'check_in_time' => $checkIn?->format('H:i:s'),
                'check_out_time' => $checkOut?->format('H:i:s'),
                'method' => $attendance->method,
            ] : null,
            'leave' => $leave ? [
                'id' => $leave->id,
                'type' => $leave->type?->name,
                'status' => $leave->status,
                'is_real_leave' => $isRealLeave,
            ] : null,
            'computed' => [
                'shift_in' => $shiftIn?->toDateTimeString(),
                'shift_out' => $shiftOut?->toDateTimeString(),
                'scheduled_minutes' => $scheduledMinutes,
                'scheduled_seconds' => isset($scheduledSeconds) ? $scheduledSeconds : null,
                'shift_in_ts' => $shiftIn?->getTimestamp(),
                'shift_out_ts' => $shiftOut?->getTimestamp(),
                'in_at' => $inAt?->toDateTimeString(),
                'out_at' => $outAt?->toDateTimeString(),
                'work_minutes' => $workMinutes,
                'work_seconds' => isset($workSeconds) ? $workSeconds : null,
                'in_at_ts' => $inAt?->getTimestamp(),
                'out_at_ts' => $outAt?->getTimestamp(),
                'raw_late_minutes' => $rawLateMinutes,
                'tier' => $tier,
            ],
            'settings' => [
                'tl1_start' => $tl1Start,
                'tl1_end' => $tl1End,
                'tl2_start' => $tl2Start,
                'tl2_end' => $tl2End,
                'tl3_start' => $tl3Start,
            ],
        ];
    }
}
