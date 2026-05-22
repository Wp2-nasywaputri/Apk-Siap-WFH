<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\EmployeeSchedule;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
    private const WFH_WHITELIST_RADIUS_METERS = 50.0;

    public function index(Request $request)
    {
        $query = Attendance::with('employee');

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->integer('employee_id'));
        }

        if ($request->filled('date')) {
            $query->where('date', $request->date('date'));
        }

        if ($request->filled('from')) {
            $query->where('date', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->where('date', '<=', $request->date('to'));
        }

        return response()->json($query->orderByDesc('date')->paginate(50));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => ['required', 'integer'],
            'date' => ['nullable', 'date'],
            'type' => ['required', 'in:check_in,check_out'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'file', 'image', 'max:4096'],
        ]);

        if ($validator->fails()) {
            Log::warning('Attendance request rejected: validation failed', [
                'path' => $request->path(),
                'ip' => $request->ip(),
                'user_id' => optional($request->user())->id,
                'employee_id' => $request->input('employee_id'),
                'has_latitude' => $request->has('latitude'),
                'has_longitude' => $request->has('longitude'),
                'type' => $request->input('type'),
                'errors' => $validator->errors()->toArray(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first() ?: 'Data tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $employee = Employee::with('type')->findOrFail($data['employee_id']);
        $now = Carbon::now();
        $date = isset($data['date']) ? Carbon::parse($data['date'])->toDateString() : $now->toDateString();

        if ((bool) ($employee->wfh_whitelist ?? false)) {
            $hasHomeCoords = $employee->home_latitude !== null && $employee->home_longitude !== null;

            if ((! array_key_exists('latitude', $data) || ! array_key_exists('longitude', $data) || $data['latitude'] === null || $data['longitude'] === null) && $hasHomeCoords) {
                $data['latitude'] = (float) $employee->home_latitude;
                $data['longitude'] = (float) $employee->home_longitude;

                Log::info('Attendance whitelist: lat/long missing, using home coordinates fallback', [
                    'path' => $request->path(),
                    'ip' => $request->ip(),
                    'user_id' => optional($request->user())->id,
                    'employee_id' => $employee->id,
                    'type' => $data['type'],
                ]);
            }

            if ($hasHomeCoords && array_key_exists('latitude', $data) && array_key_exists('longitude', $data) && $data['latitude'] !== null && $data['longitude'] !== null) {
                $distance = $this->haversineMeters(
                    (float) $employee->home_latitude,
                    (float) $employee->home_longitude,
                    (float) $data['latitude'],
                    (float) $data['longitude']
                );

                if ($distance > self::WFH_WHITELIST_RADIUS_METERS) {
                    Log::warning('Attendance whitelist: outside home radius (allowed)', [
                        'path' => $request->path(),
                        'ip' => $request->ip(),
                        'user_id' => optional($request->user())->id,
                        'employee_id' => $employee->id,
                        'type' => $data['type'],
                        'distance_meters' => round($distance, 1),
                        'allowed_radius_meters' => self::WFH_WHITELIST_RADIUS_METERS,
                    ]);
                }
            }
        }

        // Special handling for Security (24h shift)
        if ($data['type'] === 'check_out' && $employee->isSecurity()) {
            // If check out is between 00:00 and 10:00, it might be for yesterday's shift
            if ($now->hour < 10) {
                $yesterday = $now->copy()->subDay()->toDateString();
                $yesterdayAttendance = Attendance::where('employee_id', $employee->id)
                    ->where('date', $yesterday)
                    ->whereNotNull('check_in')
                    ->whereNull('check_out')
                    ->first();

                if ($yesterdayAttendance) {
                    $date = $yesterday;
                }
            }
        }

        $attendance = Attendance::firstOrNew([
            'employee_id' => $data['employee_id'],
            'date' => $date,
        ]);

        if ($data['type'] === 'check_in') {
            $attendance->check_in = $now;
            if (isset($data['latitude'])) $attendance->latitude = $data['latitude'];
            if (isset($data['longitude'])) $attendance->longitude = $data['longitude'];
            if (isset($data['notes'])) $attendance->address = $data['notes']; // Use address field if exists or notes

            if ($request->hasFile('photo')) {
                $oldNotes = $attendance->notes; // notes field used for selfie path in old logic
                if (is_string($oldNotes) && str_contains($oldNotes, '/')) {
                    Storage::disk('public')->delete($oldNotes);
                }
                $attendance->notes = $request->file('photo')->store('absensi/selfie', 'public');
            }
        } else {
            $attendance->check_out = $now;
            if (isset($data['latitude'])) $attendance->latitude_out = $data['latitude'];
            if (isset($data['longitude'])) $attendance->longitude_out = $data['longitude'];
            if (isset($data['notes'])) $attendance->address_out = $data['notes'];

            if ($request->hasFile('photo')) {
                if ($attendance->selfie_path_out) {
                    Storage::disk('public')->delete($attendance->selfie_path_out);
                }
                $attendance->selfie_path_out = $request->file('photo')->store('absensi/selfie_out', 'public');
            }
        }

        $attendance->method = 'mobile';
        $attendance->status = $this->calculateStatus($attendance);
        $attendance->save();

        return response()->json($attendance->load('employee'));
    }

    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $r = 6371000.0;
        $lat1Rad = deg2rad($lat1);
        $lat2Rad = deg2rad($lat2);
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos($lat1Rad) * cos($lat2Rad) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $r * $c;
    }

    public function checkIn(Request $request)
    {
        $request->merge(['type' => 'check_in']);

        return $this->store($request);
    }

    public function checkOut(Request $request)
    {
        $request->merge(['type' => 'check_out']);

        return $this->store($request);
    }

    public function mobileCheckIn(Request $request)
    {
        $user = $request->user();

        $employee = Employee::findForUser($user) ?? abort(404);

        $timestamp = $request->input('timestamp');
        if ($timestamp) {
            try {
                $date = Carbon::parse($timestamp)->toDateString();
            } catch (\Throwable $e) {
                Log::warning('Attendance request rejected: invalid timestamp', [
                    'path' => $request->path(),
                    'ip' => $request->ip(),
                    'user_id' => optional($request->user())->id,
                    'employee_id' => $employee->id,
                    'timestamp' => $timestamp,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Format timestamp tidak valid.',
                ], 422);
            }
        } else {
            $date = null;
        }

        $request->merge([
            'employee_id' => $employee->id,
            'date' => $date,
            'type' => 'check_in',
        ]);

        return $this->store($request);
    }

    public function mobileCheckOut(Request $request)
    {
        $user = $request->user();

        $employee = Employee::findForUser($user) ?? abort(404);

        $timestamp = $request->input('timestamp');
        if ($timestamp) {
            try {
                $date = Carbon::parse($timestamp)->toDateString();
            } catch (\Throwable $e) {
                Log::warning('Attendance request rejected: invalid timestamp', [
                    'path' => $request->path(),
                    'ip' => $request->ip(),
                    'user_id' => optional($request->user())->id,
                    'employee_id' => $employee->id,
                    'timestamp' => $timestamp,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Format timestamp tidak valid.',
                ], 422);
            }
        } else {
            $date = null;
        }

        $request->merge([
            'employee_id' => $employee->id,
            'date' => $date,
            'type' => 'check_out',
        ]);

        return $this->store($request);
    }

    public function mobileUploadWfhReport(Request $request)
    {
        $user = $request->user();

        $employee = Employee::findForUser($user) ?? abort(404);

        $data = $request->validate([
            'date' => ['required', 'date'],
            'wfh_report' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:20480'],
        ]);

        $date = Carbon::parse($data['date'])->toDateString();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->first();

        if (! $attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada data absensi pada tanggal tersebut.',
            ], 422);
        }

        if ($attendance->wfh_report_path) {
            Storage::disk('public')->delete($attendance->wfh_report_path);
        }

        $path = $request->file('wfh_report')->store('wfh-reports', 'public');

        $attendance->wfh_report_path = $path;
        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Laporan WFH berhasil diupload.',
        ]);
    }

    public function mobileHistory(Request $request)
    {
        $user = $request->user();

        $employee = Employee::findForUser($user) ?? abort(404);

        $start = $request->query('start_date');
        $end = $request->query('end_date');

        $query = Attendance::where('employee_id', $employee->id);

        if ($start) {
            $query->where('date', '>=', Carbon::parse($start)->toDateString());
        }

        if ($end) {
            $query->where('date', '<=', Carbon::parse($end)->toDateString());
        }

        $items = $query->orderBy('date')->get()->map(function (Attendance $attendance) {
            return [
                'id' => $attendance->id,
                'date' => optional($attendance->date)->toDateString(),
                'checkIn' => optional($attendance->check_in)->format('H:i'),
                'checkOut' => optional($attendance->check_out)->format('H:i'),
                'status' => $attendance->status,
            ];
        });

        return response()->json($items->values());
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

        if ($schedule->status === 'off') {
            return 'present';
        }

        if ($attendance->check_in === null) {
            return 'absent';
        }

        $shift = $schedule->shift;

        $shiftStart = Carbon::parse($attendance->date->toDateString() . ' ' . $shift->check_in_time);
        $allowed = $shiftStart->copy()->addMinutes($shift->late_tolerance_minutes);

        if ($attendance->check_in->gt($allowed)) {
            return 'late';
        }

        return 'present';
    }
}
