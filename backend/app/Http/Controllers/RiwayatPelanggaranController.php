<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeViolationHistory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class RiwayatPelanggaranController extends Controller
{
    public function index(Employee $pegawai)
    {
        $items = $pegawai->violationHistories()->latest('date')->get();

        return response()->json($items);
    }

    public function store(Request $request, Employee $pegawai)
    {
        $data = $this->validateData($request);

        $data['employee_id'] = $pegawai->id;

        $this->handleFile($request, $data);

        $item = EmployeeViolationHistory::create($data);

        return response()->json($item, 201);
    }

    public function show(EmployeeViolationHistory $riwayatPelanggaran)
    {
        return response()->json($riwayatPelanggaran);
    }

    public function update(Request $request, EmployeeViolationHistory $riwayatPelanggaran)
    {
        $data = $this->validateData($request, true);

        $this->handleFile($request, $data, $riwayatPelanggaran);

        $riwayatPelanggaran->update($data);

        return response()->json($riwayatPelanggaran);
    }

    public function destroy(EmployeeViolationHistory $riwayatPelanggaran)
    {
        if ($riwayatPelanggaran->evidence_path) {
            Storage::disk('public')->delete($riwayatPelanggaran->evidence_path);
        }

        $riwayatPelanggaran->delete();

        return response()->json([], 204);
    }

    protected function validateData(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'violation_type' => [$required, 'string', 'max:255'],
            'date' => ['nullable', 'date'],
            'sanction' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'bukti' => ['nullable', 'file', 'max:4096'],
        ]);
    }

    protected function handleFile(Request $request, array &$data, ?EmployeeViolationHistory $model = null): void
    {
        if ($request->hasFile('bukti')) {
            if ($model && $model->evidence_path) {
                Storage::disk('public')->delete($model->evidence_path);
            }

            $data['evidence_path'] = $request->file('bukti')->store('pegawai/bukti_pelanggaran', 'public');
        }
    }
}

