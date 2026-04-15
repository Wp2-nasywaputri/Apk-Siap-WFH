<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LocationLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MonitoringPageController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());

        return view('monitoring.wfh', [
            'date' => $date,
        ]);
    }

    public function data(Request $request)
    {
        $date = $request->input('date');

        if (!$date) {
            $date = Carbon::today()->toDateString();
        }

        $logs = LocationLog::with('employee')
            ->whereDate('datetime', $date)
            ->orderBy('datetime')
            ->get()
            ->groupBy('employee_id');

        $items = $logs->map(function ($group) {
            $last = $group->last();
            $employee = $last->employee;

            return [
                'id' => $employee->id,
                'name' => $employee->name,
                'latitude' => $last->latitude,
                'longitude' => $last->longitude,
                'last_datetime' => $last->datetime?->toDateTimeString(),
                'photo_url' => $employee->photo_path ? asset('storage/' . $employee->photo_path) : null,
                'home_latitude' => $employee->home_latitude,
                'home_longitude' => $employee->home_longitude,
            ];
        })->values();

        return response()->json($items);
    }

    public function employeePath(Request $request, Employee $employee)
    {
        $date = $request->input('date');

        if (!$date) {
            $date = Carbon::today()->toDateString();
        }

        $logs = LocationLog::where('employee_id', $employee->id)
            ->whereDate('datetime', $date)
            ->orderBy('datetime')
            ->get();

        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'photo_url' => $employee->photo_path ? asset('storage/' . $employee->photo_path) : null,
            ],
            'home' => [
                'latitude' => $employee->home_latitude,
                'longitude' => $employee->home_longitude,
            ],
            'logs' => $logs->map(function (LocationLog $log) {
                return [
                    'latitude' => $log->latitude,
                    'longitude' => $log->longitude,
                    'datetime' => $log->datetime?->toDateTimeString(),
                ];
            })->values(),
        ]);
    }
}

