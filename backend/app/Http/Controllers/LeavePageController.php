<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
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

    public function reportPdf(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $employeeId = (int) $request->input('employee_id', 0);

        if (! $isAdmin && $user) {
            $employee = Employee::findForUser($user);
            if (! $employee) {
                abort(403);
            }
            $employeeId = (int) $employee->id;
        }

        $query = LeaveRequest::query()
            ->with(['employee.type', 'type'])
            ->whereHas('employee', function ($q) {
                $q->whereDoesntHave('type', function ($qq) {
                    $qq->whereRaw('upper(name) = ?', ['KOMISIONER']);
                });
            });

        if ($employeeId > 0) {
            $query->where('employee_id', $employeeId);
        }

        $leaveTypeId = $request->input('leave_type_id');
        if ($leaveTypeId !== null && $leaveTypeId !== '') {
            $query->where('leave_type_id', (int) $leaveTypeId);
        }

        $date = $request->input('date');
        if ($date !== null && $date !== '') {
            $query->whereDate('date', Carbon::parse($date)->toDateString());
        }

        $leaves = $query->orderBy('date')->orderBy('employee_id')->get();

        $employee = $employeeId > 0 ? Employee::find($employeeId) : null;

        $leaveLabelMap = [
            'Masuk Terlambat > 2 Jam' => 'Izin Masuk Terlambat > 2 Jam',
            'Pulang Cepat' => 'Izin Pulang Cepat',
        ];

        $type = null;
        if ($leaveTypeId !== null && $leaveTypeId !== '') {
            $type = LeaveType::find((int) $leaveTypeId);
        }

        $pdf = Pdf::loadView('reports.leaves_pdf', [
            'leaves' => $leaves,
            'employee' => $employee,
            'type' => $type,
            'date' => $date ? Carbon::parse($date) : null,
            'leaveLabelMap' => $leaveLabelMap,
        ])->setPaper('a4', 'landscape');

        $suffix = $employee ? ('_' . $employee->name) : '_semua_pegawai';
        $fileName = 'izin_koreksi' . $suffix . '.pdf';

        return $pdf->download($fileName);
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
