<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LocationLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LocationLogController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'timestamp' => ['required', 'string'],
        ]);

        $user = $request->user();

        $employee = Employee::where('email', $user->email)->firstOrFail();

        $datetime = Carbon::parse($data['timestamp']);

        $log = LocationLog::create([
            'employee_id' => $employee->id,
            'datetime' => $datetime,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
        ]);

        return response()->json([
            'success' => true,
            'id' => $log->id,
        ]);
    }

    public function reportMockGps(Request $request)
    {
        $user = $request->user();

        $employee = Employee::where('email', $user->email)->firstOrFail();

        $employee->mock_gps_detected = true;
        $employee->mock_gps_last_at = Carbon::now();
        $employee->save();

        return response()->json([
            'success' => true,
            'message' => 'Mock GPS flag updated',
        ]);
    }
}
