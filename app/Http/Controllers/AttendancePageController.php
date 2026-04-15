<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AttendancePageController extends Controller
{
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

        $attendances = $query->orderByDesc('date')->paginate(20)->withQueryString();
        $employees = Employee::orderBy('name')->get();

        return view('attendances.index', compact('attendances', 'employees'));
    }
}

