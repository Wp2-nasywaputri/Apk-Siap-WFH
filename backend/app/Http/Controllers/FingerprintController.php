<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\FingerprintParserService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FingerprintController extends Controller
{
    protected FingerprintParserService $parser;

    public function __construct(FingerprintParserService $parser)
    {
        $this->parser = $parser;
    }

    public function upload(Request $request)
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $summary = $this->parser->parseCsv($data['file']);

        $employeeIds = collect($summary)->pluck('employee_id')->filter()->unique()->all();

        $employees = Employee::whereIn('id', $employeeIds)
            ->get()
            ->keyBy('id');

        $preview = collect($summary)->map(function (array $row) use ($employees) {
            $employee = $employees->get($row['employee_id']);

            return [
                'employee_id' => $row['employee_id'],
                'employee_name' => $employee?->name,
                'date' => $row['date'],
                'check_in' => $row['check_in'],
                'check_out' => $row['check_out'],
                'status' => $row['status'],
            ];
        })->values();

        return response()->json([
            'message' => 'Fingerprint logs imported successfully',
            'preview' => $preview,
        ]);
    }
}
