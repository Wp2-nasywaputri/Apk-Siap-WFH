<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeChildBirthCertificate;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class AktaKelahiranController extends Controller
{
    public function index(Employee $pegawai)
    {
        $items = $pegawai->childrenBirthCertificates()->latest('birth_date')->get();

        return response()->json($items);
    }

    public function store(Request $request, Employee $pegawai)
    {
        $data = $this->validateData($request);

        $data['employee_id'] = $pegawai->id;

        $this->handleFile($request, $data);

        $item = EmployeeChildBirthCertificate::create($data);

        return response()->json($item, 201);
    }

    public function show(EmployeeChildBirthCertificate $aktaKelahiran)
    {
        return response()->json($aktaKelahiran);
    }

    public function update(Request $request, EmployeeChildBirthCertificate $aktaKelahiran)
    {
        $data = $this->validateData($request, true);

        $this->handleFile($request, $data, $aktaKelahiran);

        $aktaKelahiran->update($data);

        return response()->json($aktaKelahiran);
    }

    public function destroy(EmployeeChildBirthCertificate $aktaKelahiran)
    {
        if ($aktaKelahiran->certificate_path) {
            Storage::disk('public')->delete($aktaKelahiran->certificate_path);
        }

        $aktaKelahiran->delete();

        return response()->json([], 204);
    }

    protected function validateData(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'child_name' => [$required, 'string', 'max:255'],
            'relationship' => ['nullable', 'string', 'max:50'],
            'birth_date' => ['nullable', 'date'],
            'akta' => ['nullable', 'file', 'max:4096'],
        ]);
    }

    protected function handleFile(Request $request, array &$data, ?EmployeeChildBirthCertificate $model = null): void
    {
        if ($request->hasFile('akta')) {
            if ($model && $model->certificate_path) {
                Storage::disk('public')->delete($model->certificate_path);
            }

            $data['certificate_path'] = $request->file('akta')->store('pegawai/akta_kelahiran', 'public');
        }
    }
}
