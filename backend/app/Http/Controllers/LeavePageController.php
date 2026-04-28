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
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $employees = Employee::query()
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();
        $types = LeaveType::orderBy('name')->get();

        $query = LeaveRequest::with(['employee', 'type']);

        if ($isAdmin) {
            if ($request->filled('employee_id')) {
                $query->where('employee_id', $request->integer('employee_id'));
            }
        } elseif ($user) {
            $employee = Employee::findForUser($user);
            if ($employee) {
                $query->where('employee_id', $employee->id);
                $employees = collect([$employee]);
            } else {
                $query->whereRaw('1 = 0');
                $employees = collect();
            }
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->integer('leave_type_id'));
        }

        if ($request->filled('date')) {
            $query->where('date', $request->date('date'));
        }

        $leaves = $query->orderByDesc('date')->paginate(20)->withQueryString();

        return view('leaves.index', compact('employees', 'types', 'leaves', 'isAdmin'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'leave_type_id' => ['required', 'string'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        if (! $isAdmin && $user) {
            $employee = Employee::findForUser($user);
            if (! $employee) {
                abort(403);
            }
            $data['employee_id'] = $employee->id;
        }

        $data['status'] = 'approved';

        if ($data['leave_type_id'] === 'TBL') {
            $tblType = LeaveType::firstOrCreate(['name' => 'TBL']);
            $data['leave_type_id'] = $tblType->id;
        }

        LeaveRequest::create($data);

        return redirect()
            ->route('leaves.index', [
                'employee_id' => $data['employee_id'],
            ]);
    }

    public function destroy(LeaveRequest $leave)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if (! $isAdmin && $user) {
            $employee = Employee::findForUser($user);
            if (! $employee || $employee->id !== $leave->employee_id) {
                abort(403);
            }
        }

        $leave->delete();

        return redirect()->route('leaves.index');
    }
}
