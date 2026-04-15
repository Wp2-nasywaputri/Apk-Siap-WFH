<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeJobHistory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class RiwayatJabatanController extends Controller
{
    public function index(Employee $pegawai)
    {
        $items = $pegawai->jobHistories()->latest('start_date')->get();

        return response()->json($items);
    }

    public function store(Request $request, Employee $pegawai)
    {
        $data = $this->validateData($request);

        $data['employee_id'] = $pegawai->id;

        $this->handleFile($request, $data);

        $item = EmployeeJobHistory::create($data);

        return response()->json($item, 201);
    }

    public function show(EmployeeJobHistory $riwayatJabatan)
    {
        return response()->json($riwayatJabatan);
    }

    public function update(Request $request, EmployeeJobHistory $riwayatJabatan)
    {
        $data = $this->validateData($request, true);

        $this->handleFile($request, $data, $riwayatJabatan);

        $riwayatJabatan->update($data);

        return response()->json($riwayatJabatan);
    }

    public function destroy(EmployeeJobHistory $riwayatJabatan)
    {
        if ($riwayatJabatan->decree_path) {
            Storage::disk('public')->delete($riwayatJabatan->decree_path);
        }

        $riwayatJabatan->delete();

        return response()->json([], 204);
    }

    protected function validateData(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'position' => [$required, 'string', 'max:255'],
            'work_unit' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'decree_number' => ['nullable', 'string', 'max:255'],
            'sk' => ['nullable', 'file', 'max:4096'],
        ]);
    }

    protected function handleFile(Request $request, array &$data, ?EmployeeJobHistory $model = null): void
    {
        if ($request->hasFile('sk')) {
            if ($model && $model->decree_path) {
                Storage::disk('public')->delete($model->decree_path);
            }

            $data['decree_path'] = $request->file('sk')->store('pegawai/sk_jabatan', 'public');
        }
    }
}

