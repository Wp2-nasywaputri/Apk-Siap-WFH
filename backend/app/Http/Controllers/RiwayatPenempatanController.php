<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeePlacementHistory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class RiwayatPenempatanController extends Controller
{
    public function index(Employee $pegawai)
    {
        $items = $pegawai->placementHistories()->latest('start_date')->get();

        return response()->json($items);
    }

    public function store(Request $request, Employee $pegawai)
    {
        $data = $this->validateData($request);

        $data['employee_id'] = $pegawai->id;

        $this->handleFile($request, $data);

        $item = EmployeePlacementHistory::create($data);

        return response()->json($item, 201);
    }

    public function show(EmployeePlacementHistory $riwayatPenempatan)
    {
        return response()->json($riwayatPenempatan);
    }

    public function update(Request $request, EmployeePlacementHistory $riwayatPenempatan)
    {
        $data = $this->validateData($request, true);

        $this->handleFile($request, $data, $riwayatPenempatan);

        $riwayatPenempatan->update($data);

        return response()->json($riwayatPenempatan);
    }

    public function destroy(EmployeePlacementHistory $riwayatPenempatan)
    {
        if ($riwayatPenempatan->decree_path) {
            Storage::disk('public')->delete($riwayatPenempatan->decree_path);
        }

        $riwayatPenempatan->delete();

        return response()->json([], 204);
    }

    protected function validateData(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'work_unit' => [$required, 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'sk' => ['nullable', 'file', 'max:4096'],
        ]);
    }

    protected function handleFile(Request $request, array &$data, ?EmployeePlacementHistory $model = null): void
    {
        if ($request->hasFile('sk')) {
            if ($model && $model->decree_path) {
                Storage::disk('public')->delete($model->decree_path);
            }

            $data['decree_path'] = $request->file('sk')->store('pegawai/sk_penempatan', 'public');
        }
    }
}

