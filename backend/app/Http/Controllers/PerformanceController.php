<?php

namespace App\Http\Controllers;

use App\Services\PerformanceCalculationService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PerformanceController extends Controller
{
    protected PerformanceCalculationService $service;

    public function __construct(PerformanceCalculationService $service)
    {
        $this->service = $service;
    }

    public function calculate(Request $request)
    {
        $data = $request->validate([
            'year' => ['required', 'integer'],
            'month' => ['required', 'integer', 'between:1,12'],
            'employee_ids' => ['nullable', 'array'],
            'employee_ids.*' => ['integer'],
        ]);

        $results = $this->service->calculate(
            $data['year'],
            $data['month'],
            $data['employee_ids'] ?? null
        );

        return response()->json([
            'data' => $results,
        ]);
    }
}

