<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeEducationHistory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class RiwayatPendidikanController extends Controller
{
    public function index(Employee $pegawai)
    {
        $items = $pegawai->educationHistories()->latest()->get();

        return response()->json($items);
    }

    public function store(Request $request, Employee $pegawai)
    {
        $data = $this->validateData($request);

        $data['employee_id'] = $pegawai->id;

        $this->handleFile($request, $data);

        $item = EmployeeEducationHistory::create($data);

        return response()->json($item, 201);
    }

    public function show(EmployeeEducationHistory $riwayatPendidikan)
    {
        return response()->json($riwayatPendidikan);
    }

    public function update(Request $request, EmployeeEducationHistory $riwayatPendidikan)
    {
        $data = $this->validateData($request, true);

        $this->handleFile($request, $data, $riwayatPendidikan);

        $riwayatPendidikan->update($data);

        return response()->json($riwayatPendidikan);
    }

    public function destroy(EmployeeEducationHistory $riwayatPendidikan)
    {
        if ($riwayatPendidikan->certificate_path) {
            Storage::disk('public')->delete($riwayatPendidikan->certificate_path);
        }

        $riwayatPendidikan->delete();

        return response()->json([], 204);
    }

    protected function validateData(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'level' => [$required, 'string', 'max:10'],
            'institution_name' => [$required, 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
            'year_start' => ['nullable', 'integer'],
            'year_end' => ['nullable', 'integer'],
            'gpa' => ['nullable', 'numeric', 'between:0,4'],
            'is_last' => ['nullable', 'boolean'],
            'ijazah' => ['nullable', 'file', 'max:4096'],
        ]);
    }

    protected function handleFile(Request $request, array &$data, ?EmployeeEducationHistory $model = null): void
    {
        if ($request->hasFile('ijazah')) {
            if ($model && $model->certificate_path) {
                Storage::disk('public')->delete($model->certificate_path);
            }

            $data['certificate_path'] = $request->file('ijazah')->store('pegawai/ijazah', 'public');
        }
    }
}

