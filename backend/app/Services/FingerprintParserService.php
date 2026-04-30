<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\FingerprintLog;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;

class FingerprintParserService
{
    public function parseCsv(UploadedFile $file): array
    {
        $path = $file->getRealPath();

        if ($path === false) {
            return [
                'summary' => [],
                'skipped' => [
                    'invalid_rows' => 0,
                    'unknown_employee_rows' => 0,
                    'unknown_employee_ids' => [],
                ],
            ];
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            return [
                'summary' => [],
                'skipped' => [
                    'invalid_rows' => 0,
                    'unknown_employee_rows' => 0,
                    'unknown_employee_ids' => [],
                ],
            ];
        }

        $allLogs = [];
        $knownEmployeeExists = [];
        $unknownEmployeeIds = [];
        $skippedInvalidRows = 0;
        $skippedUnknownEmployeeRows = 0;

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if ($line === '') continue;

            $parsed = $this->parseLine($line);
            if ($parsed === null) {
                $skippedInvalidRows++;
                continue;
            }

            [$employeeId, $datetime, $deviceId, $rawData, $eventType] = $parsed;

            if ($employeeId <= 0) {
                $skippedInvalidRows++;
                continue;
            }

            if (! array_key_exists($employeeId, $knownEmployeeExists)) {
                $knownEmployeeExists[$employeeId] = Employee::whereKey($employeeId)->exists();
            }

            if (! $knownEmployeeExists[$employeeId]) {
                $skippedUnknownEmployeeRows++;
                $unknownEmployeeIds[$employeeId] = ($unknownEmployeeIds[$employeeId] ?? 0) + 1;
                continue;
            }

            FingerprintLog::create([
                'employee_id' => $employeeId,
                'datetime' => $datetime,
                'device_id' => $deviceId,
                'event_type' => $eventType,
                'raw_data' => $rawData,
            ]);

            $allLogs[] = [
                'employee_id' => $employeeId,
                'datetime' => $datetime,
                'eventType' => $eventType,
            ];
        }

        fclose($handle);

        // Group by employee to handle their logic separately
        $groupedByEmployee = collect($allLogs)->groupBy('employee_id');
        $summary = [];

        foreach ($groupedByEmployee as $employeeId => $logs) {
            $employee = Employee::with('type')->find($employeeId);
            if (!$employee) continue;

            $isSecurity = $employee->isSecurity();
            $sortedLogs = $logs->sortBy('datetime');

            $aggregated = [];

            foreach ($sortedLogs as $log) {
                $dt = $log['datetime'];
                $dateStr = $dt->toDateString();
                $type = $log['eventType'];

                // Special logic for Security: check-out in early morning belongs to yesterday
                if ($isSecurity && $dt->hour < 10 && ($type === null || in_array($type, [1, 5], true))) {
                    $yesterdayStr = $dt->copy()->subDay()->toDateString();
                    
                    // Logic: If it's early morning, assume it belongs to yesterday's shift
                    // if yesterday has a check-in or if the schedule for yesterday was a workday
                    $hasYesterdayCheckIn = isset($aggregated[$yesterdayStr]) && $aggregated[$yesterdayStr]['check_in'] !== null;
                    
                    if (!$hasYesterdayCheckIn) {
                        $dbYesterday = Attendance::where('employee_id', $employeeId)
                            ->where('date', $yesterdayStr)
                            ->whereNotNull('check_in')
                            ->first();
                        $hasYesterdayCheckIn = ($dbYesterday !== null);
                    }

                    if ($hasYesterdayCheckIn) {
                        $dateStr = $yesterdayStr;
                    } else {
                        // Even if no check-in yesterday, if this is a morning log for Security, 
                        // we should be careful about creating a new row for today just for a "check-out"
                        // If it's only a check-out and no check-in, and it's early morning, 
                        // it's almost certainly a late check-out from an unrecorded check-in yesterday.
                        if ($type === 1 || $type === 5 || $type === null) {
                            $dateStr = $yesterdayStr;
                        }
                    }
                }

                if (!isset($aggregated[$dateStr])) {
                    $aggregated[$dateStr] = [
                        'employee_id' => $employeeId,
                        'date' => $dateStr,
                        'check_in' => null,
                        'check_out' => null,
                    ];
                }

                if ($type === null) {
                    if ($aggregated[$dateStr]['check_in'] === null || $dt->lt($aggregated[$dateStr]['check_in'])) {
                        $aggregated[$dateStr]['check_in'] = $dt;
                    }
                    if ($aggregated[$dateStr]['check_out'] === null || $dt->gt($aggregated[$dateStr]['check_out'])) {
                        $aggregated[$dateStr]['check_out'] = $dt;
                    }
                } elseif (in_array($type, [0, 4], true)) {
                    if ($aggregated[$dateStr]['check_in'] === null || $dt->lt($aggregated[$dateStr]['check_in'])) {
                        $aggregated[$dateStr]['check_in'] = $dt;
                    }
                } elseif (in_array($type, [1, 5], true)) {
                    if ($aggregated[$dateStr]['check_out'] === null || $dt->gt($aggregated[$dateStr]['check_out'])) {
                        $aggregated[$dateStr]['check_out'] = $dt;
                    }
                }
            }

            foreach ($aggregated as $data) {
                $attendance = Attendance::firstOrNew([
                    'employee_id' => $data['employee_id'],
                    'date' => $data['date'],
                ]);

                $isEdited = $this->isEditedAttendance($attendance);
                if ($isEdited && ($attendance->check_in !== null || $attendance->check_out !== null)) {
                    continue;
                }

                if ($data['check_in'] !== null) {
                    if ($attendance->check_in === null || $data['check_in']->lt($attendance->check_in)) {
                        $attendance->check_in = $data['check_in'];
                    }
                }

                if ($data['check_out'] !== null) {
                    if ($attendance->check_out === null || $data['check_out']->gt($attendance->check_out)) {
                        $attendance->check_out = $data['check_out'];
                    }
                }

                $attendance->method = 'fingerprint';
                $attendance->status = $this->calculateStatus($attendance);
                
                // If this is a record that only has a check-out and it's for a Security 
                // and we already pushed it to yesterday, we might end up with a blank row 
                // for the current day if we're not careful. 
                // However, the logic above already changes $dateStr.
                
                // One more check: If check_in and check_out are both null, don't save.
                if ($attendance->check_in === null && $attendance->check_out === null) {
                    continue;
                }
                
                $attendance->save();

                // GHOST CLEANUP: If we just saved a record for "yesterday", 
                // check if there's a "ghost" record for "today" (the original date of the log)
                // that was created by a previous faulty import.
                if ($isSecurity) {
                    $possibleGhostDate = Carbon::parse($data['date'])->addDay()->toDateString();
                    $ghost = Attendance::where('employee_id', $employeeId)
                        ->where('date', $possibleGhostDate)
                        ->where('method', 'fingerprint')
                        ->whereNull('check_in')
                        ->whereNotNull('check_out')
                        ->first();
                    
                    if ($ghost && $ghost->check_out->hour < 10) {
                        // If the ghost's checkout is the same as what we just processed or similar, delete it.
                        // To be safe, we only delete if it has NO check_in.
                        $ghost->delete();
                    }
                }

                $summary[] = [
                    'employee_id' => $attendance->employee_id,
                    'date' => $attendance->date?->toDateString(),
                    'check_in' => $attendance->check_in?->toDateTimeString(),
                    'check_out' => $attendance->check_out?->toDateTimeString(),
                    'status' => $attendance->status,
                ];
            }
        }

        return [
            'summary' => $summary,
            'skipped' => [
                'invalid_rows' => $skippedInvalidRows,
                'unknown_employee_rows' => $skippedUnknownEmployeeRows,
                'unknown_employee_ids' => $unknownEmployeeIds,
            ],
        ];
    }

    protected function parseLine(string $line): ?array
    {
        $csv = str_getcsv($line);

        if (count($csv) >= 2) {
            $employeeIdValue = $csv[0] ?? null;
            $datetimeValue = $csv[1] ?? null;

            if ($employeeIdValue !== null && $employeeIdValue !== '' && $datetimeValue !== null && $datetimeValue !== '') {
                $employeeId = (int) $employeeIdValue;
                $datetime = Carbon::parse($datetimeValue);
                $deviceId = $csv[2] ?? null;
                $rawData = $csv[3] ?? $line;

                return [$employeeId, $datetime, $deviceId, $rawData, null];
            }
        }

        $columns = preg_split('/\s+/', $line);

        if (!$columns || count($columns) < 3) {
            return null;
        }

        $employeeIdValue = $columns[0] ?? null;
        $datePart = $columns[1] ?? null;
        $timePart = $columns[2] ?? null;
        $deviceId = $columns[3] ?? null;
        $eventTypeValue = $columns[4] ?? null;

        if ($employeeIdValue === null || $employeeIdValue === '' || $datePart === null || $timePart === null) {
            return null;
        }

        $employeeId = (int) $employeeIdValue;
        $datetime = Carbon::parse($datePart . ' ' . $timePart);
        $eventType = $eventTypeValue !== null && $eventTypeValue !== '' ? (int) $eventTypeValue : null;

        return [$employeeId, $datetime, $deviceId, $line, $eventType];
    }

    protected function isHeaderRow(array $row): bool
    {
        $joined = strtolower(implode(',', $row));

        return str_contains($joined, 'employee') || str_contains($joined, 'datetime');
    }

    protected function isEditedAttendance(Attendance $attendance): bool
    {
        if (! $attendance->exists) {
            return false;
        }

        if ($attendance->method === 'manual') {
            return true;
        }

        if (! empty($attendance->admin_notes)) {
            return true;
        }

        if (! empty($attendance->correction_status)) {
            return true;
        }

        if (! empty($attendance->correction_reason)) {
            return true;
        }

        if ((bool) ($attendance->correction_verified ?? false)) {
            return true;
        }

        if (! empty($attendance->correction_flag) || ! empty($attendance->correction_note)) {
            return true;
        }

        if (! empty($attendance->corrected_at) || ! empty($attendance->corrected_by_user_id)) {
            return true;
        }

        return false;
    }

    protected function calculateStatus(Attendance $attendance): string
    {
        $schedule = EmployeeSchedule::with('shift')
            ->where('employee_id', $attendance->employee_id)
            ->where('date', $attendance->date)
            ->first();

        if ($schedule === null || $schedule->shift === null) {
            return 'present';
        }

        if ($attendance->check_in === null) {
            return 'absent';
        }

        $shift = $schedule->shift;

        $dateString = $attendance->date instanceof Carbon
            ? $attendance->date->toDateString()
            : (string) $attendance->date;

        $shiftStart = Carbon::parse($dateString . ' ' . $shift->check_in_time);
        $allowed = $shiftStart->copy()->addMinutes($shift->late_tolerance_minutes);

        if ($attendance->check_in->gt($allowed)) {
            return 'late';
        }

        return 'present';
    }
}
