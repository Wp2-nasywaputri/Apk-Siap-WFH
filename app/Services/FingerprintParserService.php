<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\EmployeeSchedule;
use App\Models\FingerprintLog;
use App\Models\WorkShift;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;

class FingerprintParserService
{
    public function parseCsv(UploadedFile $file): void
    {
        $path = $file->getRealPath();

        if ($path === false) {
            return;
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            return;
        }

        $aggregated = [];
        $isFirstRow = true;

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            if ($isFirstRow && $this->isHeaderRow($row)) {
                $isFirstRow = false;
                continue;
            }

            $isFirstRow = false;

            $columns = array_pad($row, 4, null);

            $employeeIdValue = $columns[0];
            $datetimeValue = $columns[1];
            $deviceId = $columns[2];
            $rawData = $columns[3];

            if (!$employeeIdValue || !$datetimeValue) {
                continue;
            }

            $employeeId = (int) $employeeIdValue;
            $datetime = Carbon::parse($datetimeValue);
            $dateString = $datetime->toDateString();

            FingerprintLog::create([
                'employee_id' => $employeeId,
                'datetime' => $datetime,
                'device_id' => $deviceId,
                'raw_data' => $rawData,
            ]);

            $key = $employeeId . '|' . $dateString;

            if (!isset($aggregated[$key])) {
                $aggregated[$key] = [
                    'employee_id' => $employeeId,
                    'date' => $dateString,
                    'check_in' => $datetime,
                    'check_out' => $datetime,
                ];
            } else {
                if ($datetime->lt($aggregated[$key]['check_in'])) {
                    $aggregated[$key]['check_in'] = $datetime;
                }

                if ($datetime->gt($aggregated[$key]['check_out'])) {
                    $aggregated[$key]['check_out'] = $datetime;
                }
            }
        }

        fclose($handle);

        foreach ($aggregated as $data) {
            $attendance = Attendance::firstOrNew([
                'employee_id' => $data['employee_id'],
                'date' => $data['date'],
            ]);

            $attendance->check_in = $data['check_in'];
            $attendance->check_out = $data['check_out'];
            $attendance->method = 'fingerprint';
            $attendance->status = $this->calculateStatus($attendance);
            $attendance->save();
        }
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

        $shiftStart = Carbon::parse($attendance->date . ' ' . $shift->check_in_time);
        $allowed = $shiftStart->copy()->addMinutes($shift->late_tolerance_minutes);

        if ($attendance->check_in->gt($allowed)) {
            return 'late';
        }

        return 'present';
    }
}

