<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeRankHistory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class RiwayatPangkatController extends Controller
{
    public function index(Employee $pegawai)
    {
        $items = $pegawai->rankHistories()->latest('effective_date')->get();

        return response()->json($items);
    }

    public function store(Request $request, Employee $pegawai)
    {
        $data = $this->validateData($request);

        $data['employee_id'] = $pegawai->id;

        $this->handleFile($request, $data);

        $item = EmployeeRankHistory::create($data);

        return response()->json($item, 201);
    }

    public function show(EmployeeRankHistory $riwayatPangkat)
    {
        return response()->json($riwayatPangkat);
    }

    public function update(Request $request, EmployeeRankHistory $riwayatPangkat)
    {
        $data = $this->validateData($request, true);

        $this->handleFile($request, $data, $riwayatPangkat);

        $riwayatPangkat->update($data);

        return response()->json($riwayatPangkat);
    }

    public function destroy(EmployeeRankHistory $riwayatPangkat)
    {
        if ($riwayatPangkat->decree_path) {
            Storage::disk('public')->delete($riwayatPangkat->decree_path);
        }

        $riwayatPangkat->delete();

        return response()->json([], 204);
    }

    protected function validateData(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'rank' => [$required, 'string', 'max:255'],
            'grade' => ['nullable', 'string', 'max:10'],
            'effective_date' => ['nullable', 'date'],
            'decree_number' => ['nullable', 'string', 'max:255'],
            'sk' => ['nullable', 'file', 'max:4096'],
        ]);
    }

    protected function handleFile(Request $request, array &$data, ?EmployeeRankHistory $model = null): void
    {
        if ($request->hasFile('sk')) {
            if ($model && $model->decree_path) {
                Storage::disk('public')->delete($model->decree_path);
            }

            $data['decree_path'] = $request->file('sk')->store('pegawai/sk_pangkat', 'public');
        }
    }
}

