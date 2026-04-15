<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LeavePageController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::orderBy('name')->get();
        $types = LeaveType::orderBy('name')->get();

        $query = LeaveRequest::with(['employee', 'type']);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->integer('employee_id'));
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->integer('leave_type_id'));
        }

        if ($request->filled('date')) {
            $query->where('date', $request->date('date'));
        }

        $leaves = $query->orderByDesc('date')->paginate(20)->withQueryString();

        return view('leaves.index', compact('employees', 'types', 'leaves'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $data['status'] = 'approved';

        LeaveRequest::create($data);

        return redirect()
            ->route('leaves.index', [
                'employee_id' => $data['employee_id'],
            ]);
    }

    public function destroy(LeaveRequest $leave)
    {
        $leave->delete();

        return redirect()->route('leaves.index');
    }
}

