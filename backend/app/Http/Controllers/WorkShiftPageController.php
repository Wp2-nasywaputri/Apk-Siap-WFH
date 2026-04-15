<?php

namespace App\Http\Controllers;

use App\Models\WorkShift;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class WorkShiftPageController extends Controller
{
    public function index()
    {
        $shifts = WorkShift::orderBy('shift_name')->paginate(20);

        return view('shifts.index', compact('shifts'));
    }

    public function create()
    {
        return view('shifts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shift_name' => ['required', 'string', 'max:255'],
            'check_in_time' => ['required', 'date_format:H:i'],
            'check_out_time' => ['required', 'date_format:H:i'],
            'late_tolerance_minutes' => ['nullable', 'integer', 'min:0'],
            'overtime_start_time' => ['nullable', 'date_format:H:i'],
        ]);

        WorkShift::create([
            'shift_name' => $data['shift_name'],
            'check_in_time' => $data['check_in_time'] . ':00',
            'check_out_time' => $data['check_out_time'] . ':00',
            'late_tolerance_minutes' => $data['late_tolerance_minutes'] ?? 0,
            'overtime_start_time' => isset($data['overtime_start_time'])
                ? $data['overtime_start_time'] . ':00'
                : null,
        ]);

        return redirect()->route('shifts.index');
    }

    public function edit(WorkShift $shift)
    {
        return view('shifts.edit', compact('shift'));
    }

    public function update(Request $request, WorkShift $shift)
    {
        $data = $request->validate([
            'shift_name' => ['required', 'string', 'max:255'],
            'check_in_time' => ['required', 'date_format:H:i'],
            'check_out_time' => ['required', 'date_format:H:i'],
            'late_tolerance_minutes' => ['nullable', 'integer', 'min:0'],
            'overtime_start_time' => ['nullable', 'date_format:H:i'],
        ]);

        $shift->update([
            'shift_name' => $data['shift_name'],
            'check_in_time' => $data['check_in_time'] . ':00',
            'check_out_time' => $data['check_out_time'] . ':00',
            'late_tolerance_minutes' => $data['late_tolerance_minutes'] ?? 0,
            'overtime_start_time' => isset($data['overtime_start_time'])
                ? $data['overtime_start_time'] . ':00'
                : null,
        ]);

        return redirect()->route('shifts.index');
    }

    public function destroy(WorkShift $shift)
    {
        $shift->delete();

        return redirect()->route('shifts.index');
    }
}

