<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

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
            'proof_file' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf'],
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

        $proofFile = $request->file('proof_file');
        unset($data['proof_file']);

        $leave = LeaveRequest::create($data);

        if ($proofFile) {
            $leave->proof_path = $proofFile->store('leaves/proofs', 'public');
            $leave->proof_mime = (string) ($proofFile->getMimeType() ?? '');
            $leave->proof_original_name = (string) ($proofFile->getClientOriginalName() ?? '');
            $leave->save();
        }

        return redirect()
            ->route('leaves.index', [
                'employee_id' => $data['employee_id'],
            ]);
    }

    public function proof(LeaveRequest $leave)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if (! $isAdmin && $user) {
            $employee = Employee::findForUser($user);
            if (! $employee || $employee->id !== $leave->employee_id) {
                abort(403);
            }
        }

        if (! $leave->proof_path) {
            abort(404);
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($leave->proof_path)) {
            abort(404);
        }

        $name = $leave->proof_original_name ?: basename($leave->proof_path);
        $headers = [
            'Content-Disposition' => 'inline; filename="' . addcslashes($name, '"\\') . '"',
        ];
        if ($leave->proof_mime) {
            $headers['Content-Type'] = $leave->proof_mime;
        }

        return $disk->response($leave->proof_path, $name, $headers);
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

        if ($leave->proof_path) {
            Storage::disk('public')->delete($leave->proof_path);
        }
        $leave->delete();

        return redirect()->route('leaves.index');
    }
}
