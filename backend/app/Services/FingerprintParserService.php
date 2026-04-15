<?php

namespace App\Services;

use App\Models\Attendance;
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
            return [];
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            return [];
        }

        $aggregated = [];

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $parsed = $this->parseLine($line);

            if ($parsed === null) {
                continue;
            }

            [$employeeId, $datetime, $deviceId, $rawData, $eventType] = $parsed;

            $dateString = $datetime->toDateString();

            FingerprintLog::create([
                'employee_id' => $employeeId,
                'datetime' => $datetime,
                'device_id' => $deviceId,
                'event_type' => $eventType,
                'raw_data' => $rawData,
            ]);

            $key = $employeeId . '|' . $dateString;

            if (!isset($aggregated[$key])) {
                $aggregated[$key] = [
                    'employee_id' => $employeeId,
                    'date' => $dateString,
                    'check_in' => null,
                    'check_out' => null,
                ];
            }

            if ($eventType === null) {
                if ($aggregated[$key]['check_in'] === null || $datetime->lt($aggregated[$key]['check_in'])) {
                    $aggregated[$key]['check_in'] = $datetime;
                }

                if ($aggregated[$key]['check_out'] === null || $datetime->gt($aggregated[$key]['check_out'])) {
                    $aggregated[$key]['check_out'] = $datetime;
                }

                continue;
            }

            if (in_array($eventType, [0, 4], true)) {
                if ($aggregated[$key]['check_in'] === null || $datetime->lt($aggregated[$key]['check_in'])) {
                    $aggregated[$key]['check_in'] = $datetime;
                }
            } elseif (in_array($eventType, [1, 5], true)) {
                if ($aggregated[$key]['check_out'] === null || $datetime->gt($aggregated[$key]['check_out'])) {
                    $aggregated[$key]['check_out'] = $datetime;
                }
            }
        }

        fclose($handle);

        $summary = [];

        foreach ($aggregated as $data) {
            $attendance = Attendance::firstOrNew([
                'employee_id' => $data['employee_id'],
                'date' => $data['date'],
            ]);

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
            $attendance->save();

            $summary[] = [
                'employee_id' => $attendance->employee_id,
                'date' => $attendance->date?->toDateString(),
                'check_in' => $attendance->check_in?->toDateTimeString(),
                'check_out' => $attendance->check_out?->toDateTimeString(),
                'status' => $attendance->status,
            ];
        }

        return $summary;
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
