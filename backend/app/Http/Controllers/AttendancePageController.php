<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LocationLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class AttendancePageController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
        $isSuperAdmin = $user && $user->isSuperAdmin();

        $selfEmployee = null;

        $query = Attendance::with('employee');

        if ($isAdmin) {
            if ($request->filled('employee_id')) {
                $query->where('employee_id', $request->integer('employee_id'));
            }
        } elseif ($user) {
            $selfEmployee = Employee::findForUser($user);
            if ($selfEmployee) {
                $query->where('employee_id', $selfEmployee->id);
            } else {
                $query->whereRaw('1 = 0');
            }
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

        $employees = $isAdmin
            ? Employee::query()
                ->whereDoesntHave('type', function ($q) {
                    $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
                })
                ->orderByRaw('COALESCE(sort_order, 999999)')
                ->orderBy('name')
                ->get()
            : ($selfEmployee ? collect([$selfEmployee]) : collect());

        return view('attendances.index', compact('attendances', 'employees', 'selfEmployee', 'isSuperAdmin'));
    }

    public function create()
    {
        $this->ensureSuperAdmin();
        $employees = Employee::query()
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();
        return view('attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'check_in_time' => ['nullable', 'string'],
            'check_out_time' => ['nullable', 'string'],
            'status' => ['required', 'in:present,late,absent'],
            'admin_notes' => ['nullable', 'string'],
            'correction_reason' => ['nullable', 'string', 'max:255'],
            'selfie_in' => ['nullable', 'image', 'max:5120'],
            'selfie_out' => ['nullable', 'image', 'max:5120'],
        ]);

        $dateStr = Carbon::parse($data['date'])->toDateString();
        $checkIn = null;
        $checkOut = null;

        if (! empty($data['check_in_time'])) {
            $checkIn = Carbon::parse($dateStr . ' ' . $data['check_in_time']);
        }

        if (! empty($data['check_out_time'])) {
            $checkOut = Carbon::parse($dateStr . ' ' . $data['check_out_time']);
        }

        // Gunakan updateOrCreate agar tidak melanggar unique constraint (employee_id, date)
        // Jika sudah ada data di tanggal tersebut, maka akan diperbarui
        $attendance = Attendance::updateOrCreate(
            [
                'employee_id' => $data['employee_id'],
                'date' => $dateStr,
            ],
            [
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'status' => $data['status'],
                'admin_notes' => $data['admin_notes'],
                'method' => 'manual',
                'correction_status' => 'verified',
                'correction_reason' => $data['correction_reason'] ?? 'Absen Manual Pengguna IOS',
                'correction_verified' => true,
                'corrected_at' => now(),
                'corrected_by_user_id' => auth()->id(),
            ]
        );

        if ($request->hasFile('selfie_in')) {
            $oldNotes = $attendance->notes;
            if (is_string($oldNotes) && str_contains($oldNotes, '/')) {
                Storage::disk('public')->delete($oldNotes);
            }
            $attendance->notes = $request->file('selfie_in')->store('absensi/selfie_manual', 'public');
        }

        if ($request->hasFile('selfie_out')) {
            if ($attendance->selfie_path_out) {
                Storage::disk('public')->delete($attendance->selfie_path_out);
            }
            $attendance->selfie_path_out = $request->file('selfie_out')->store('absensi/selfie_out_manual', 'public');
        }

        $attendance->save();

        return redirect()
            ->route('attendances.index')
            ->with('status', 'Data absensi manual berhasil disimpan.');
    }

    public function edit(Attendance $attendance)
    {
        $this->ensureSuperAdmin();

        return view('attendances.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'date' => ['required', 'date'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'status' => ['required', 'in:present,late,absent'],
            'admin_notes' => ['nullable', 'string'],
            'correction_status' => ['nullable', 'in:pending,verified,rejected'],
            'correction_reason' => ['nullable', 'string', 'max:255'],
            'correction_verified' => ['nullable', 'boolean'],
            'selfie_in' => ['nullable', 'image', 'max:5120'],
            'selfie_out' => ['nullable', 'image', 'max:5120'],
        ]);

        $attendance->date = Carbon::parse($data['date'])->toDateString();

        if (! empty($data['check_in_time'])) {
            $attendance->check_in = Carbon::parse($data['date'].' '.$data['check_in_time']);
        } else {
            $attendance->check_in = null;
        }

        if (! empty($data['check_out_time'])) {
            $attendance->check_out = Carbon::parse($data['date'].' '.$data['check_out_time']);
        } else {
            $attendance->check_out = null;
        }

        $attendance->status = $data['status'];
        $attendance->admin_notes = $data['admin_notes'] ?? null;
        
        $attendance->correction_status = $data['correction_status'] ?? null;
        $attendance->correction_reason = $data['correction_reason'] ?? null;
        $attendance->correction_verified = $request->has('correction_verified');

        if ($attendance->correction_status === 'verified') {
            $attendance->corrected_at = now();
            $attendance->corrected_by_user_id = auth()->id();
        }

        if ($request->boolean('remove_selfie_in')) {
            $oldNotes = $attendance->notes;
            if (is_string($oldNotes) && str_contains($oldNotes, '/')) {
                Storage::disk('public')->delete($oldNotes);
                $attendance->notes = null;
            }
        }

        if ($request->hasFile('selfie_in')) {
            $oldNotes = $attendance->notes;
            if (is_string($oldNotes) && str_contains($oldNotes, '/')) {
                Storage::disk('public')->delete($oldNotes);
            }
            $attendance->notes = $request->file('selfie_in')->store('absensi/selfie_manual', 'public');
        }

        if ($request->boolean('remove_selfie_out')) {
            if ($attendance->selfie_path_out) {
                Storage::disk('public')->delete($attendance->selfie_path_out);
                $attendance->selfie_path_out = null;
            }
        }

        if ($request->hasFile('selfie_out')) {
            if ($attendance->selfie_path_out) {
                Storage::disk('public')->delete($attendance->selfie_path_out);
            }
            $attendance->selfie_path_out = $request->file('selfie_out')->store('absensi/selfie_out_manual', 'public');
        }
        
        $attendance->save();

        return redirect()
            ->route('attendances.index', $request->only('employee_id', 'from', 'to'))
            ->with('status', 'Data absensi berhasil diperbarui.');
    }

    public function destroy(Attendance $attendance)
    {
        $this->ensureSuperAdmin();

        $employeeId = $attendance->employee_id;
        $date = $attendance->date;

        $attendance->delete();

        if ($employeeId && $date) {
            LocationLog::where('employee_id', $employeeId)
                ->whereDate('datetime', $date)
                ->delete();
        }

        return redirect()
            ->route('attendances.index')
            ->with('status', 'Data absensi berhasil dihapus.');
    }

    public function uploadWfhReport(Request $request, Attendance $attendance)
    {
        $this->ensureCanUploadWfhReport($attendance);

        $data = $request->validate([
            'wfh_report' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:20480'],
        ]);

        if ($attendance->wfh_report_path) {
            Storage::disk('public')->delete($attendance->wfh_report_path);
        }

        $path = $request->file('wfh_report')->store('wfh-reports', 'public');

        $attendance->wfh_report_path = $path;
        $attendance->save();

        return redirect()
            ->back()
            ->with('status', 'Laporan WFH berhasil diupload.');
    }

    private function ensureSuperAdmin(): void
    {
        $user = auth()->user();

        if (! $user || ! $user->isSuperAdmin()) {
            abort(403);
        }
    }

    private function ensureAdmin(): void
    {
        $user = auth()->user();

        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }
    }

    private function ensureCanUploadWfhReport(Attendance $attendance): void
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        if ($user->isAdmin()) {
            return;
        }

        $selfEmployee = Employee::findForUser($user);

        if (! $selfEmployee || (int) $attendance->employee_id !== (int) $selfEmployee->id) {
            abort(403);
        }
    }
}
