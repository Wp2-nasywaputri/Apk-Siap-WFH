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

        $monthParam = (string) $request->input('month', '');
        $startDateParam = (string) $request->input('start_date', '');
        $endDateParam = (string) $request->input('end_date', '');

        if ($monthParam !== '') {
            $monthDate = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
            $query->whereBetween('date', [
                $monthDate->copy()->startOfDay()->toDateString(),
                $monthDate->copy()->endOfMonth()->startOfDay()->toDateString(),
            ]);
        } elseif ($startDateParam !== '' || $endDateParam !== '') {
            $start = $startDateParam !== '' ? Carbon::parse($startDateParam) : Carbon::parse($endDateParam);
            $end = $endDateParam !== '' ? Carbon::parse($endDateParam) : Carbon::parse($startDateParam);
            if ($end->lt($start)) {
                [$start, $end] = [$end, $start];
            }
            $query->whereBetween('date', [
                $start->copy()->startOfDay()->toDateString(),
                $end->copy()->startOfDay()->toDateString(),
            ]);
        } elseif ($request->filled('date')) {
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

        $periodMonth = (string) $request->input('month', '');
        $year = (int) $request->input('year', 0);
        $month = (int) $request->input('month_num', 0);
        $startDateParam = (string) $request->input('start_date', '');
        $endDateParam = (string) $request->input('end_date', '');
        $dateParam = (string) $request->input('date', '');

        $periodStart = null;
        $periodEnd = null;
        $periodLabel = '-';

        if ($periodMonth !== '') {
            $periodStart = Carbon::createFromFormat('Y-m', $periodMonth)->startOfMonth();
            $periodEnd = $periodStart->copy()->endOfMonth();
            $periodLabel = 'Bulan ' . strtoupper($periodStart->translatedFormat('F Y'));
        } elseif ($year > 0 && $month >= 1 && $month <= 12) {
            $periodStart = Carbon::create($year, $month, 1)->startOfMonth();
            $periodEnd = $periodStart->copy()->endOfMonth();
            $periodLabel = 'Bulan ' . strtoupper($periodStart->translatedFormat('F Y'));
        } elseif ($startDateParam !== '' || $endDateParam !== '') {
            $periodStart = $startDateParam !== '' ? Carbon::parse($startDateParam) : Carbon::parse($endDateParam);
            $periodEnd = $endDateParam !== '' ? Carbon::parse($endDateParam) : Carbon::parse($startDateParam);
            if ($periodEnd->lt($periodStart)) {
                [$periodStart, $periodEnd] = [$periodEnd, $periodStart];
            }
            if ($periodStart->isSameDay($periodEnd)) {
                $periodLabel = $periodStart->translatedFormat('d F Y');
            } else {
                $periodLabel = $periodStart->translatedFormat('d F Y') . ' s/d ' . $periodEnd->translatedFormat('d F Y');
            }
        } elseif ($dateParam !== '') {
            $periodStart = Carbon::parse($dateParam);
            $periodEnd = $periodStart->copy();
            $periodLabel = $periodStart->translatedFormat('d F Y');
        }

        if ($periodStart && $periodEnd) {
            $query->whereBetween('date', [
                $periodStart->copy()->startOfDay()->toDateString(),
                $periodEnd->copy()->startOfDay()->toDateString(),
            ]);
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
            'periodLabel' => $periodLabel,
            'leaveLabelMap' => $leaveLabelMap,
        ])->setPaper('a4', 'landscape');

        $suffix = $employee ? ('_' . $employee->name) : '_semua_pegawai';
        $fileName = 'izin_koreksi' . $suffix . '.pdf';

        return $pdf->download($fileName);
    }

    public function edit(Request $request, LeaveRequest $leave)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if (! $isAdmin && $user) {
            $employee = Employee::findForUser($user);
            if (! $employee || $employee->id !== $leave->employee_id) {
                abort(403);
            }
        }

        $employees = Employee::query()
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();

        if (! $isAdmin && $user) {
            $employee = Employee::findForUser($user);
            $employees = $employee ? collect([$employee]) : collect();
        }

        $types = LeaveType::orderBy('name')->get();

        $leaveLabelMap = [
            'Masuk Terlambat > 2 Jam' => 'Izin Masuk Terlambat > 2 Jam',
            'Pulang Cepat' => 'Izin Pulang Cepat',
        ];
        $excludedTypes = ['Lupa Absen Masuk', 'Lupa Absen Pulang'];

        return view('leaves.edit', compact('leave', 'employees', 'types', 'isAdmin', 'leaveLabelMap', 'excludedTypes'));
    }

    public function update(Request $request, LeaveRequest $leave)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if (! $isAdmin && $user) {
            $employee = Employee::findForUser($user);
            if (! $employee || $employee->id !== $leave->employee_id) {
                abort(403);
            }
        }

        $data = $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'leave_type_id' => ['required', 'string'],
            'description' => ['nullable', 'string', 'max:255'],
            'proof_file' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf'],
            'remove_proof' => ['nullable', 'boolean'],
            'redirect' => ['nullable', 'string'],
        ]);

        if (! $isAdmin) {
            unset($data['employee_id']);
        }

        $leaveTypeInput = (string) $data['leave_type_id'];
        unset($data['leave_type_id']);

        if ($leaveTypeInput === 'TBL') {
            $tblType = LeaveType::firstOrCreate(['name' => 'TBL']);
            $leave->leave_type_id = $tblType->id;
        } else {
            $leave->leave_type_id = (int) $leaveTypeInput;
        }

        if ($isAdmin && ! empty($data['employee_id'])) {
            $leave->employee_id = (int) $data['employee_id'];
        }

        $leave->date = Carbon::parse($data['date'])->toDateString();
        $leave->description = $data['description'] ?? null;

        $proofFile = $request->file('proof_file');
        $removeProof = $request->boolean('remove_proof');

        if ($removeProof && $leave->proof_path) {
            Storage::disk('public')->delete($leave->proof_path);
            $leave->proof_path = null;
            $leave->proof_mime = null;
            $leave->proof_original_name = null;
        }

        if ($proofFile) {
            if ($leave->proof_path) {
                Storage::disk('public')->delete($leave->proof_path);
            }
            $leave->proof_path = $proofFile->store('leaves/proofs', 'public');
            $leave->proof_mime = (string) ($proofFile->getMimeType() ?? '');
            $leave->proof_original_name = (string) ($proofFile->getClientOriginalName() ?? '');
        }

        $leave->save();

        $redirect = $data['redirect'] ?? null;
        if (is_string($redirect) && $redirect !== '' && str_starts_with($redirect, url('/'))) {
            return redirect()->to($redirect);
        }

        return redirect()->route('leaves.index');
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
