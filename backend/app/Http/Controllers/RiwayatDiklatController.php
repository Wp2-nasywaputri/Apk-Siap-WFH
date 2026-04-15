<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeTrainingHistory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class RiwayatDiklatController extends Controller
{
    public function index(Employee $pegawai)
    {
        $items = $pegawai->trainingHistories()->latest('start_date')->get();

        return response()->json($items);
    }

    public function store(Request $request, Employee $pegawai)
    {
        $data = $this->validateData($request);

        $data['employee_id'] = $pegawai->id;

        $this->handleFile($request, $data);

        $item = EmployeeTrainingHistory::create($data);

        return response()->json($item, 201);
    }

    public function show(EmployeeTrainingHistory $riwayatDiklat)
    {
        return response()->json($riwayatDiklat);
    }

    public function update(Request $request, EmployeeTrainingHistory $riwayatDiklat)
    {
        $data = $this->validateData($request, true);

        $this->handleFile($request, $data, $riwayatDiklat);

        $riwayatDiklat->update($data);

        return response()->json($riwayatDiklat);
    }

    public function destroy(EmployeeTrainingHistory $riwayatDiklat)
    {
        if ($riwayatDiklat->certificate_path) {
            Storage::disk('public')->delete($riwayatDiklat->certificate_path);
        }

        $riwayatDiklat->delete();

        return response()->json([], 204);
    }

    protected function validateData(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'training_name' => [$required, 'string', 'max:255'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'sertifikat' => ['nullable', 'file', 'max:4096'],
        ]);
    }

    protected function handleFile(Request $request, array &$data, ?EmployeeTrainingHistory $model = null): void
    {
        if ($request->hasFile('sertifikat')) {
            if ($model && $model->certificate_path) {
                Storage::disk('public')->delete($model->certificate_path);
            }

            $data['certificate_path'] = $request->file('sertifikat')->store('pegawai/sertifikat_diklat', 'public');
        }
    }
}

