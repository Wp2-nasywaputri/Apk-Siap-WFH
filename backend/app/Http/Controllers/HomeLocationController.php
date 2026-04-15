<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class HomeLocationController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $employee = Employee::where('email', $user->email)->firstOrFail();

        return response()->json([
            'latitude' => $employee->home_latitude,
            'longitude' => $employee->home_longitude,
            'locked' => (bool) $employee->home_location_locked,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $user = $request->user();
        $employee = Employee::where('email', $user->email)->firstOrFail();

        if ($employee->home_location_locked && $employee->home_latitude !== null && $employee->home_longitude !== null) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi rumah sudah dikunci. Hubungi admin untuk mengubah.',
            ], 423);
        }

        $employee->home_latitude = $data['latitude'];
        $employee->home_longitude = $data['longitude'];
        $employee->home_location_set_at = Carbon::now();
        $employee->home_location_locked = true;
        $employee->save();

        return response()->json([
            'success' => true,
            'latitude' => $employee->home_latitude,
            'longitude' => $employee->home_longitude,
            'locked' => true,
        ]);
    }
}

