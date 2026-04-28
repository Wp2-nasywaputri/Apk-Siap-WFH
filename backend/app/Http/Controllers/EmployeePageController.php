<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeChildBirthCertificate;
use App\Models\EmployeeEducationHistory;
use App\Models\EmployeeJobHistory;
use App\Models\EmployeePlacementHistory;
use App\Models\EmployeeRankHistory;
use App\Models\EmployeeStudyAssignment;
use App\Models\EmployeeOvertime;
use App\Models\EmployeeTrainingHistory;
use App\Models\EmployeeType;
use App\Models\EmployeeViolationHistory;
use App\Models\ScheduleTemplate;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use ZipArchive;

class EmployeePageController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $isAdmin = $user && $user->isAdmin();

        if ($user && $user->isEmployee()) {
            $employee = Employee::findForUser($user);

            if ($employee) {
                return redirect()->route('employees.show', $employee);
            }

            return redirect()->route('employees.create')
                ->with('status', 'Data pegawai Anda belum ada, silakan isi data induk terlebih dahulu.');
        }

        $query = Employee::with('type');

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', '%' . $search . '%')
                    ->orWhere('nip', 'ilike', '%' . $search . '%')
                    ->orWhere('nik', 'ilike', '%' . $search . '%');
            });
        }

        if ($request->filled('employee_type_id')) {
            $query->where('employee_type_id', $request->integer('employee_type_id'));
        }

        $employees = $query
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();
        $types = EmployeeType::orderBy('name')->get();

        return view('employees.index', compact('employees', 'types'));
    }

    public function create()
    {
        $types = EmployeeType::orderBy('name')->get();
        $templates = ScheduleTemplate::orderBy('name')->get();

        return view('employees.create', compact('types', 'templates'));
    }

    public function show(Employee $employee)
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $isAdmin = $user->isAdmin();
        if (! $isAdmin) {
            if (! $user->isEmployee()) {
                abort(403);
            }

            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId || $selfEmployeeId !== $employee->id) {
                abort(403);
            }
        }

        $employee->load([
            'type',
            'educationHistories',
            'jobHistories',
            'rankHistories',
            'placementHistories',
            'trainingHistories',
            'violationHistories',
            'childrenBirthCertificates',
            'studyAssignments',
            'overtimes',
        ]);

        return view('employees.show', compact('employee'));
    }

    public function reportMaster()
    {
        $user = auth()->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }

        $employees = Employee::with('type')
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('employees.report_master_pdf', [
            'employees' => $employees,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data_induk_pegawai.pdf');
    }

    public function reportDetail(Employee $employee)
    {
        $user = auth()->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }

        $employee->load([
            'type',
            'educationHistories',
            'jobHistories',
            'rankHistories',
            'placementHistories',
            'trainingHistories',
            'violationHistories',
            'childrenBirthCertificates',
            'studyAssignments',
            'overtimes',
        ]);

        $pdf = Pdf::loadView('employees.report_detail_pdf', [
            'employee' => $employee,
        ])->setPaper('a4', 'portrait');

        $fileName = 'data_pegawai_' . ($employee->nip ?: $employee->nik) . '.pdf';

        return $pdf->download($fileName);
    }

    public function downloadArchive(Employee $employee)
    {
        $user = auth()->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }

        $employee->load([
            'type',
            'educationHistories',
            'jobHistories',
            'rankHistories',
            'placementHistories',
            'trainingHistories',
            'violationHistories',
            'childrenBirthCertificates',
        ]);

        $pdf = Pdf::loadView('employees.report_detail_pdf', [
            'employee' => $employee,
        ])->setPaper('a4', 'portrait');

        $pdfContent = $pdf->output();

        $zip = new ZipArchive();
        $tmpFile = tempnam(sys_get_temp_dir(), 'arsip_kepegawaian_');

        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Tidak dapat membuat arsip ZIP.');
        }

        $zip->addFromString('01_data_pegawai.pdf', $pdfContent);

        $files = [];

        if ($employee->photo_path) {
            $files[] = ['path' => storage_path('app/public/' . $employee->photo_path), 'name' => 'lampiran/foto/' . basename($employee->photo_path)];
        }
        if ($employee->ktp_path) {
            $files[] = ['path' => storage_path('app/public/' . $employee->ktp_path), 'name' => 'lampiran/ktp/' . basename($employee->ktp_path)];
        }
        if ($employee->kk_path) {
            $files[] = ['path' => storage_path('app/public/' . $employee->kk_path), 'name' => 'lampiran/kk/' . basename($employee->kk_path)];
        }
        if ($employee->npwp_path) {
            $files[] = ['path' => storage_path('app/public/' . $employee->npwp_path), 'name' => 'lampiran/npwp/' . basename($employee->npwp_path)];
        }
        if ($employee->bpjs_path) {
            $files[] = ['path' => storage_path('app/public/' . $employee->bpjs_path), 'name' => 'lampiran/bpjs/' . basename($employee->bpjs_path)];
        }

        foreach ($employee->educationHistories as $item) {
            if ($item->certificate_path) {
                $files[] = ['path' => storage_path('app/public/' . $item->certificate_path), 'name' => 'lampiran/pendidikan/' . basename($item->certificate_path)];
            }
        }

        foreach ($employee->jobHistories as $item) {
            if ($item->decree_path) {
                $files[] = ['path' => storage_path('app/public/' . $item->decree_path), 'name' => 'lampiran/jabatan/' . basename($item->decree_path)];
            }
        }

        foreach ($employee->rankHistories as $item) {
            if ($item->decree_path) {
                $files[] = ['path' => storage_path('app/public/' . $item->decree_path), 'name' => 'lampiran/pangkat/' . basename($item->decree_path)];
            }
        }

        foreach ($employee->placementHistories as $item) {
            if ($item->decree_path) {
                $files[] = ['path' => storage_path('app/public/' . $item->decree_path), 'name' => 'lampiran/penempatan/' . basename($item->decree_path)];
            }
        }

        foreach ($employee->trainingHistories as $item) {
            if ($item->certificate_path) {
                $files[] = ['path' => storage_path('app/public/' . $item->certificate_path), 'name' => 'lampiran/diklat/' . basename($item->certificate_path)];
            }
        }

        foreach ($employee->childrenBirthCertificates as $item) {
            if ($item->certificate_path) {
                $files[] = ['path' => storage_path('app/public/' . $item->certificate_path), 'name' => 'lampiran/akta_anak/' . basename($item->certificate_path)];
            }
        }

        foreach ($files as $file) {
            if (is_file($file['path'])) {
                $zip->addFile($file['path'], $file['name']);
            }
        }

        $zip->close();

        $fileName = 'arsip_kepegawaian_' . ($employee->nip ?: $employee->nik) . '.zip';

        return response()->download($tmpFile, $fileName)->deleteFileAfterSend(true);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:employees,nip'],
            'nik' => ['required', 'string', 'max:50', 'unique:employees,nik'],
            'employee_type_id' => ['required', 'integer', 'exists:employee_types,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'tipe_asn' => ['nullable', 'in:PNS,CPNS,PPPK'],
            'schedule_template_id' => ['nullable', 'integer', 'exists:schedule_templates,id'],
            'is_ios_user' => ['nullable', 'boolean'],
            'position' => ['nullable', 'string', 'max:255'],
            'golongan' => ['nullable', 'string', 'max:50'],
            'work_unit' => ['nullable', 'string', 'max:255'],
            'place_of_birth' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'religion' => ['nullable', 'string', 'max:50'],
            'marital_status' => ['nullable', 'string', 'max:50'],
            'blood_type' => ['nullable', 'string', 'max:5'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', 'unique:employees,email'],
            'address' => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive'],
            'join_date' => ['nullable', 'date'],
            'contract_start_date' => ['nullable', 'date'],
            'contract_end_date' => ['nullable', 'date'],
            'base_allowance' => ['nullable', 'numeric', 'min:0'],
            'last_education' => ['nullable', 'string', 'max:255'],
            'current_education' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'file', 'max:4096'],
            'ktp' => ['nullable', 'file', 'max:4096'],
            'kk' => ['nullable', 'file', 'max:4096'],
            'npwp' => ['nullable', 'file', 'max:4096'],
            'bpjs' => ['nullable', 'file', 'max:4096'],
        ]);

        if (!isset($data['status'])) {
            $data['status'] = 'active';
        }
        if (Schema::hasColumn('employees', 'is_ios_user')) {
            $data['is_ios_user'] = $request->boolean('is_ios_user');
        } else {
            unset($data['is_ios_user']);
        }
        if (Schema::hasColumn('employees', 'sort_order') && (auth()->user() && auth()->user()->isAdmin())) {
            $data['sort_order'] = $request->filled('sort_order') ? $request->integer('sort_order') : null;
        } else {
            unset($data['sort_order']);
        }

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('pegawai/foto', 'public');
        }
        if ($request->hasFile('ktp')) {
            $data['ktp_path'] = $request->file('ktp')->store('pegawai/ktp', 'public');
        }
        if ($request->hasFile('kk')) {
            $data['kk_path'] = $request->file('kk')->store('pegawai/kk', 'public');
        }
        if ($request->hasFile('npwp')) {
            $data['npwp_path'] = $request->file('npwp')->store('pegawai/npwp', 'public');
        }
        if ($request->hasFile('bpjs')) {
            $data['bpjs_path'] = $request->file('bpjs')->store('pegawai/bpjs', 'public');
        }

        Employee::create($data);

        return redirect()->route('employees.index');
    }

    public function edit(Employee $employee)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if (! $user) {
            abort(403);
        }

        if (! $isAdmin) {
            if (! $user->isEmployee()) {
                abort(403);
            }

            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId || $selfEmployeeId !== $employee->id) {
                abort(403);
            }
        }

        $types = EmployeeType::orderBy('name')->get();
        $templates = ScheduleTemplate::orderBy('name')->get();

        return view('employees.edit', compact('employee', 'types', 'templates', 'isAdmin'));
    }

    public function device(Employee $employee)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if (! $isAdmin) {
            abort(403);
        }

        return view('employees.device', compact('employee'));
    }

    public function updateDevice(Request $request, Employee $employee)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if (! $isAdmin) {
            abort(403);
        }

        $data = $request->validate([
            'home_latitude' => ['nullable', 'numeric'],
            'home_longitude' => ['nullable', 'numeric'],
            'device_imei' => ['nullable', 'string', 'max:255'],
            'home_location_locked' => ['nullable', 'boolean'],
            'device_imei_locked' => ['nullable', 'boolean'],
        ]);

        $employee->home_latitude = $data['home_latitude'] ?? null;
        $employee->home_longitude = $data['home_longitude'] ?? null;
        $employee->device_imei = $data['device_imei'] ?? null;
        $employee->home_location_locked = $request->boolean('home_location_locked');
        $employee->device_imei_locked = $request->boolean('device_imei_locked');
        $employee->save();

        return redirect()
            ->route('employees.device', $employee)
            ->with('success', 'Lokasi & perangkat berhasil diperbarui.');
    }

    public function update(Request $request, Employee $employee)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if (! $user) {
            abort(403);
        }

        if (! $isAdmin) {
            if (! $user->isEmployee()) {
                abort(403);
            }

            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId || $selfEmployeeId !== $employee->id) {
                abort(403);
            }
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:employees,nip,' . $employee->id],
            'nik' => ['required', 'string', 'max:50', 'unique:employees,nik,' . $employee->id],
            'employee_type_id' => ['required', 'integer', 'exists:employee_types,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'tipe_asn' => ['nullable', 'in:PNS,CPNS,PPPK'],
            'schedule_template_id' => ['nullable', 'integer', 'exists:schedule_templates,id'],
            'is_ios_user' => ['nullable', 'boolean'],
            'position' => ['nullable', 'string', 'max:255'],
            'golongan' => ['nullable', 'string', 'max:50'],
            'work_unit' => ['nullable', 'string', 'max:255'],
            'place_of_birth' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'religion' => ['nullable', 'string', 'max:50'],
            'marital_status' => ['nullable', 'string', 'max:50'],
            'blood_type' => ['nullable', 'string', 'max:5'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', 'unique:employees,email,' . $employee->id],
            'address' => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive'],
            'join_date' => ['nullable', 'date'],
            'contract_start_date' => ['nullable', 'date'],
            'contract_end_date' => ['nullable', 'date'],
            'base_allowance' => ['nullable', 'numeric', 'min:0'],
            'last_education' => ['nullable', 'string', 'max:255'],
            'current_education' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'file', 'max:4096'],
            'ktp' => ['nullable', 'file', 'max:4096'],
            'kk' => ['nullable', 'file', 'max:4096'],
            'npwp' => ['nullable', 'file', 'max:4096'],
            'bpjs' => ['nullable', 'file', 'max:4096'],
        ]);

        if (! isset($data['status'])) {
            $data['status'] = 'active';
        }
        if ($isAdmin && Schema::hasColumn('employees', 'is_ios_user')) {
            $data['is_ios_user'] = $request->boolean('is_ios_user');
        } else {
            unset($data['is_ios_user']);
        }
        if ($isAdmin && Schema::hasColumn('employees', 'sort_order')) {
            $data['sort_order'] = $request->filled('sort_order') ? $request->integer('sort_order') : null;
        } else {
            unset($data['sort_order']);
        }

        if ($isAdmin) {
            $data['home_location_locked'] = $request->boolean('home_location_locked');
            $data['device_imei_locked'] = $request->boolean('device_imei_locked');
        }

        if ($request->hasFile('photo')) {
            if ($employee->photo_path) {
                Storage::disk('public')->delete($employee->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('pegawai/foto', 'public');
        }
        if ($request->hasFile('ktp')) {
            if ($employee->ktp_path) {
                Storage::disk('public')->delete($employee->ktp_path);
            }
            $data['ktp_path'] = $request->file('ktp')->store('pegawai/ktp', 'public');
        }
        if ($request->hasFile('kk')) {
            if ($employee->kk_path) {
                Storage::disk('public')->delete($employee->kk_path);
            }
            $data['kk_path'] = $request->file('kk')->store('pegawai/kk', 'public');
        }
        if ($request->hasFile('npwp')) {
            if ($employee->npwp_path) {
                Storage::disk('public')->delete($employee->npwp_path);
            }
            $data['npwp_path'] = $request->file('npwp')->store('pegawai/npwp', 'public');
        }
        if ($request->hasFile('bpjs')) {
            if ($employee->bpjs_path) {
                Storage::disk('public')->delete($employee->bpjs_path);
            }
            $data['bpjs_path'] = $request->file('bpjs')->store('pegawai/bpjs', 'public');
        }

        $employee->update($data);

        return redirect()->route('employees.index');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index');
    }

    public function storeEducation(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'level' => ['required', 'string', 'max:10'],
            'institution_name' => ['required', 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
            'year_start' => ['nullable', 'integer'],
            'year_end' => ['nullable', 'integer'],
            'gpa' => ['nullable', 'numeric', 'between:0,4'],
            'is_last' => ['nullable', 'boolean'],
            'ijazah' => ['nullable', 'file', 'max:4096'],
        ]);

        $data['employee_id'] = $employee->id;
        $data['is_last'] = $request->boolean('is_last');

        if ($request->hasFile('ijazah')) {
            $data['certificate_path'] = $request->file('ijazah')->store('pegawai/ijazah', 'public');
        }

        EmployeeEducationHistory::create($data);

        return redirect()->route('employees.show', $employee);
    }

    public function updateEducation(Request $request, EmployeeEducationHistory $history)
    {
        $data = $request->validate([
            'level' => ['required', 'string', 'max:255'],
            'institution_name' => ['required', 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
            'year_start' => ['nullable', 'integer'],
            'year_end' => ['nullable', 'integer'],
            'gpa' => ['nullable', 'string', 'max:10'],
            'is_last' => ['nullable', 'boolean'],
            'ijazah' => ['nullable', 'file', 'max:4096'],
        ]);

        $data['is_last'] = $request->has('is_last');

        if ($request->hasFile('ijazah')) {
            if ($history->certificate_path) {
                Storage::disk('public')->delete($history->certificate_path);
            }
            $data['certificate_path'] = $request->file('ijazah')->store('pegawai/ijazah', 'public');
        }

        $history->update($data);

        return redirect()->route('employees.show', $history->employee_id);
    }

    public function destroyEducation(EmployeeEducationHistory $history)
    {
        $employee = $history->employee;

        if ($history->certificate_path) {
            Storage::disk('public')->delete($history->certificate_path);
        }

        $history->delete();

        return redirect()->route('employees.show', $employee);
    }

    public function storeJob(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'position' => ['required', 'string', 'max:255'],
            'work_unit' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'decree_number' => ['nullable', 'string', 'max:255'],
            'sk' => ['nullable', 'file', 'max:4096'],
        ]);

        $data['employee_id'] = $employee->id;

        if ($request->hasFile('sk')) {
            $data['decree_path'] = $request->file('sk')->store('pegawai/sk_jabatan', 'public');
        }

        EmployeeJobHistory::create($data);

        return redirect()->route('employees.show', $employee);
    }

    public function updateJob(Request $request, EmployeeJobHistory $history)
    {
        $data = $request->validate([
            'position' => ['required', 'string', 'max:255'],
            'work_unit' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'decree_number' => ['nullable', 'string', 'max:255'],
            'sk' => ['nullable', 'file', 'max:4096'],
        ]);

        if ($request->hasFile('sk')) {
            if ($history->decree_path) {
                Storage::disk('public')->delete($history->decree_path);
            }
            $data['decree_path'] = $request->file('sk')->store('pegawai/sk_jabatan', 'public');
        }

        $history->update($data);

        return redirect()->route('employees.show', $history->employee_id);
    }

    public function destroyJob(EmployeeJobHistory $history)
    {
        $employee = $history->employee;

        if ($history->decree_path) {
            Storage::disk('public')->delete($history->decree_path);
        }

        $history->delete();

        return redirect()->route('employees.show', $employee);
    }

    public function storeRank(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'rank' => ['required', 'string', 'max:255'],
            'grade' => ['nullable', 'string', 'max:10'],
            'effective_date' => ['nullable', 'date'],
            'decree_number' => ['nullable', 'string', 'max:255'],
            'sk' => ['nullable', 'file', 'max:4096'],
        ]);

        $data['employee_id'] = $employee->id;

        if ($request->hasFile('sk')) {
            $data['decree_path'] = $request->file('sk')->store('pegawai/sk_pangkat', 'public');
        }

        EmployeeRankHistory::create($data);

        return redirect()->route('employees.show', $employee);
    }

    public function updateRank(Request $request, EmployeeRankHistory $history)
    {
        $data = $request->validate([
            'rank' => ['required', 'string', 'max:255'],
            'grade' => ['nullable', 'string', 'max:10'],
            'effective_date' => ['nullable', 'date'],
            'decree_number' => ['nullable', 'string', 'max:255'],
            'sk' => ['nullable', 'file', 'max:4096'],
        ]);

        if ($request->hasFile('sk')) {
            if ($history->decree_path) {
                Storage::disk('public')->delete($history->decree_path);
            }
            $data['decree_path'] = $request->file('sk')->store('pegawai/sk_pangkat', 'public');
        }

        $history->update($data);

        return redirect()->route('employees.show', $history->employee_id);
    }

    public function destroyRank(EmployeeRankHistory $history)
    {
        $employee = $history->employee;

        if ($history->decree_path) {
            Storage::disk('public')->delete($history->decree_path);
        }

        $history->delete();

        return redirect()->route('employees.show', $employee);
    }

    public function storePlacement(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'work_unit' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'sk' => ['nullable', 'file', 'max:4096'],
        ]);

        $data['employee_id'] = $employee->id;

        if ($request->hasFile('sk')) {
            $data['decree_path'] = $request->file('sk')->store('pegawai/sk_penempatan', 'public');
        }

        EmployeePlacementHistory::create($data);

        return redirect()->route('employees.show', $employee);
    }

    public function updatePlacement(Request $request, EmployeePlacementHistory $history)
    {
        $data = $request->validate([
            'work_unit' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'sk' => ['nullable', 'file', 'max:4096'],
        ]);

        if ($request->hasFile('sk')) {
            if ($history->decree_path) {
                Storage::disk('public')->delete($history->decree_path);
            }
            $data['decree_path'] = $request->file('sk')->store('pegawai/sk_penempatan', 'public');
        }

        $history->update($data);

        return redirect()->route('employees.show', $history->employee_id);
    }

    public function destroyPlacement(EmployeePlacementHistory $history)
    {
        $employee = $history->employee;

        if ($history->decree_path) {
            Storage::disk('public')->delete($history->decree_path);
        }

        $history->delete();

        return redirect()->route('employees.show', $employee);
    }

    public function storeTraining(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'training_name' => ['required', 'string', 'max:255'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'sertifikat' => ['nullable', 'file', 'max:4096'],
        ]);

        $data['employee_id'] = $employee->id;

        if ($request->hasFile('sertifikat')) {
            $data['certificate_path'] = $request->file('sertifikat')->store('pegawai/sertifikat_diklat', 'public');
        }

        EmployeeTrainingHistory::create($data);

        return redirect()->route('employees.show', $employee);
    }

    public function updateTraining(Request $request, EmployeeTrainingHistory $history)
    {
        $data = $request->validate([
            'training_name' => ['required', 'string', 'max:255'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'sertifikat' => ['nullable', 'file', 'max:4096'],
        ]);

        if ($request->hasFile('sertifikat')) {
            if ($history->certificate_path) {
                Storage::disk('public')->delete($history->certificate_path);
            }
            $data['certificate_path'] = $request->file('sertifikat')->store('pegawai/sertifikat_diklat', 'public');
        }

        $history->update($data);

        return redirect()->route('employees.show', $history->employee_id);
    }

    public function destroyTraining(EmployeeTrainingHistory $history)
    {
        $employee = $history->employee;

        if ($history->certificate_path) {
            Storage::disk('public')->delete($history->certificate_path);
        }

        $history->delete();

        return redirect()->route('employees.show', $employee);
    }

    public function storeViolation(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'violation_type' => ['required', 'string', 'max:255'],
            'date' => ['nullable', 'date'],
            'sanction' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'bukti' => ['nullable', 'file', 'max:4096'],
        ]);

        $data['employee_id'] = $employee->id;

        if ($request->hasFile('bukti')) {
            $data['evidence_path'] = $request->file('bukti')->store('pegawai/bukti_pelanggaran', 'public');
        }

        EmployeeViolationHistory::create($data);

        return redirect()->route('employees.show', $employee);
    }

    public function updateViolation(Request $request, EmployeeViolationHistory $history)
    {
        $data = $request->validate([
            'violation_type' => ['required', 'string', 'max:255'],
            'date' => ['nullable', 'date'],
            'sanction' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'bukti' => ['nullable', 'file', 'max:4096'],
        ]);

        if ($request->hasFile('bukti')) {
            if ($history->evidence_path) {
                Storage::disk('public')->delete($history->evidence_path);
            }
            $data['evidence_path'] = $request->file('bukti')->store('pegawai/bukti_pelanggaran', 'public');
        }

        $history->update($data);

        return redirect()->route('employees.show', $history->employee_id);
    }

    public function destroyViolation(EmployeeViolationHistory $history)
    {
        $employee = $history->employee;

        if ($history->evidence_path) {
            Storage::disk('public')->delete($history->evidence_path);
        }

        $history->delete();

        return redirect()->route('employees.show', $employee);
    }

    public function storeChild(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'child_name' => ['required', 'string', 'max:255'],
            'relationship' => ['nullable', 'string', 'max:50'],
            'birth_date' => ['nullable', 'date'],
            'akta' => ['nullable', 'file', 'max:4096'],
        ]);

        $data['employee_id'] = $employee->id;

        if ($request->hasFile('akta')) {
            $data['certificate_path'] = $request->file('akta')->store('pegawai/akta_kelahiran', 'public');
        }

        EmployeeChildBirthCertificate::create($data);

        return redirect()->route('employees.show', $employee);
    }

    public function updateChild(Request $request, EmployeeChildBirthCertificate $certificate)
    {
        $data = $request->validate([
            'child_name' => ['required', 'string', 'max:255'],
            'relationship' => ['nullable', 'string', 'max:50'],
            'birth_date' => ['nullable', 'date'],
            'akta' => ['nullable', 'file', 'max:4096'],
        ]);

        if ($request->hasFile('akta')) {
            if ($certificate->certificate_path) {
                Storage::disk('public')->delete($certificate->certificate_path);
            }
            $data['certificate_path'] = $request->file('akta')->store('pegawai/akta_kelahiran', 'public');
        }

        $certificate->update($data);

        return redirect()->route('employees.show', $certificate->employee_id);
    }

    public function destroyChild(EmployeeChildBirthCertificate $certificate)
    {
        $employee = $certificate->employee;

        if ($certificate->certificate_path) {
            Storage::disk('public')->delete($certificate->certificate_path);
        }

        $certificate->delete();

        return redirect()->route('employees.show', $employee);
    }

    public function storeStudyAssignment(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date'],
            'institution_name' => ['nullable', 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
            'decree_number' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $data['employee_id'] = $employee->id;

        EmployeeStudyAssignment::create($data);

        return redirect()->route('employees.show', $employee);
    }

    public function updateStudyAssignment(Request $request, EmployeeStudyAssignment $assignment)
    {
        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date'],
            'institution_name' => ['nullable', 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
            'decree_number' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $assignment->update($data);

        return redirect()->route('employees.show', $assignment->employee_id);
    }

    public function destroyStudyAssignment(EmployeeStudyAssignment $assignment)
    {
        $employee = $assignment->employee;
        $assignment->delete();

        return redirect()->route('employees.show', $employee);
    }

    public function storeOvertime(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
            'letter_number' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $data['employee_id'] = $employee->id;

        EmployeeOvertime::create($data);

        return redirect()->route('employees.show', $employee);
    }

    public function updateOvertime(Request $request, EmployeeOvertime $overtime)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
            'letter_number' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $overtime->update($data);

        return redirect()->route('employees.show', $overtime->employee_id);
    }

    public function destroyOvertime(EmployeeOvertime $overtime)
    {
        $employee = $overtime->employee;
        $overtime->delete();

        return redirect()->route('employees.show', $employee);
    }
}
