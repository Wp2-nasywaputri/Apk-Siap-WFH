<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\FingerprintParserService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FingerprintImportPageController extends Controller
{
    protected FingerprintParserService $parser;

    public function __construct(FingerprintParserService $parser)
    {
        $this->parser = $parser;
    }

    public function index()
    {
        return view('fingerprint.import');
    }

    public function upload(Request $request)
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $result = $this->parser->parseCsv($data['file']);
        $summary = $result['summary'] ?? [];
        $skipped = $result['skipped'] ?? null;

        $employeeIds = collect($summary)->pluck('employee_id')->filter()->unique()->all();

        $employees = Employee::whereIn('id', $employeeIds)
            ->get()
            ->keyBy('id');

        $rows = collect($summary)->map(function (array $row) use ($employees) {
            $employee = $employees->get($row['employee_id']);

            return [
                'employee_id' => $row['employee_id'],
                'employee_name' => $employee?->name,
                'date' => $row['date'],
                'check_in' => $row['check_in'],
                'check_out' => $row['check_out'],
                'status' => $row['status'],
            ];
        })->values()->all();

        return view('fingerprint.import', [
            'rows' => $rows,
            'skipped' => $skipped,
        ]);
    }
}
