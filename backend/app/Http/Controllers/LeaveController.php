<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LeaveController extends Controller
{
    public function leaveTypes()
    {
        return response()->json(LeaveType::all());
    }

    public function index(Request $request)
    {
        $query = LeaveRequest::with(['employee', 'type']);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->integer('employee_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('date')) {
            $query->where('date', $request->date('date'));
        }

        return response()->json($query->orderByDesc('date')->paginate(20));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'integer'],
            'date' => ['required', 'date'],
            'leave_type_id' => ['required', 'integer'],
            'description' => ['nullable', 'string'],
        ]);

        $leave = LeaveRequest::create($data);

        return response()->json($leave->load(['employee', 'type']), 201);
    }

    public function show(LeaveRequest $leaveRequest)
    {
        $leaveRequest->load(['employee', 'type']);

        return response()->json($leaveRequest);
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        $data = $request->validate([
            'date' => ['sometimes', 'required', 'date'],
            'leave_type_id' => ['sometimes', 'required', 'integer'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'in:pending,approved,rejected'],
        ]);

        $leaveRequest->update($data);

        return response()->json($leaveRequest->load(['employee', 'type']));
    }

    public function approve(LeaveRequest $leaveRequest)
    {
        $leaveRequest->status = 'approved';
        $leaveRequest->save();

        return response()->json($leaveRequest->load(['employee', 'type']));
    }

    public function reject(LeaveRequest $leaveRequest)
    {
        $leaveRequest->status = 'rejected';
        $leaveRequest->save();

        return response()->json($leaveRequest->load(['employee', 'type']));
    }
}

