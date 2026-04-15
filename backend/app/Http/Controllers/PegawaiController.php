<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('type');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('employee_type_id')) {
            $query->where('employee_type_id', $request->integer('employee_type_id'));
        }

        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $this->handleFiles($request, $data);

        if (! isset($data['status'])) {
            $data['status'] = 'active';
        }

        $employee = Employee::create($data);

        return response()->json($employee->load('type'), 201);
    }

    public function show(Employee $pegawai)
    {
        $pegawai->load('type');

        return response()->json($pegawai);
    }

    public function update(Request $request, Employee $pegawai)
    {
        $data = $this->validateData($request, $pegawai);

        $this->handleFiles($request, $data, $pegawai);

        $pegawai->update($data);

        return response()->json($pegawai->load('type'));
    }

    public function destroy(Employee $pegawai)
    {
        $pegawai->delete();

        return response()->json([], 204);
    }

    protected function validateData(Request $request, ?Employee $employee = null): array
    {
        $id = $employee?->id;

        return $request->validate([
            'name' => [$employee ? 'sometimes' : 'required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:employees,nip,' . $id],
            'nik' => [$employee ? 'sometimes' : 'required', 'string', 'max:50', 'unique:employees,nik,' . $id],
            'employee_type_id' => [$employee ? 'sometimes' : 'required', 'integer', 'exists:employee_types,id'],
            'position' => ['nullable', 'string', 'max:255'],
            'work_unit' => ['nullable', 'string', 'max:255'],
            'place_of_birth' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'religion' => ['nullable', 'string', 'max:50'],
            'marital_status' => ['nullable', 'string', 'max:50'],
            'blood_type' => ['nullable', 'string', 'max:5'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', 'unique:employees,email,' . $id],
            'address' => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive'],
            'join_date' => ['nullable', 'date'],
            'base_allowance' => ['nullable', 'numeric', 'min:0'],
            'last_education' => ['nullable', 'string', 'max:255'],
            'current_education' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'file', 'image', 'max:2048'],
            'ktp' => ['nullable', 'file', 'max:4096'],
            'kk' => ['nullable', 'file', 'max:4096'],
            'npwp' => ['nullable', 'file', 'max:4096'],
            'bpjs' => ['nullable', 'file', 'max:4096'],
        ]);
    }

    protected function handleFiles(Request $request, array &$data, ?Employee $employee = null): void
    {
        $disk = 'public';

        if ($request->hasFile('photo')) {
            if ($employee && $employee->photo_path) {
                Storage::disk($disk)->delete($employee->photo_path);
            }

            $data['photo_path'] = $request->file('photo')->store('pegawai/foto', $disk);
        }

        if ($request->hasFile('ktp')) {
            if ($employee && $employee->ktp_path) {
                Storage::disk($disk)->delete($employee->ktp_path);
            }

            $data['ktp_path'] = $request->file('ktp')->store('pegawai/ktp', $disk);
        }

        if ($request->hasFile('kk')) {
            if ($employee && $employee->kk_path) {
                Storage::disk($disk)->delete($employee->kk_path);
            }

            $data['kk_path'] = $request->file('kk')->store('pegawai/kk', $disk);
        }

        if ($request->hasFile('npwp')) {
            if ($employee && $employee->npwp_path) {
                Storage::disk($disk)->delete($employee->npwp_path);
            }

            $data['npwp_path'] = $request->file('npwp')->store('pegawai/npwp', $disk);
        }

        if ($request->hasFile('bpjs')) {
            if ($employee && $employee->bpjs_path) {
                Storage::disk($disk)->delete($employee->bpjs_path);
            }

            $data['bpjs_path'] = $request->file('bpjs')->store('pegawai/bpjs', $disk);
        }
    }
}

