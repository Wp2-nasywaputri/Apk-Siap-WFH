<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSchedule;
use App\Services\ScheduleGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ScheduleController extends Controller
{
    protected ScheduleGeneratorService $generator;

    public function __construct(ScheduleGeneratorService $generator)
    {
        $this->generator = $generator;
    }

    public function index(Request $request)
    {
        $query = EmployeeSchedule::with(['employee', 'shift']);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->integer('employee_id'));
        }

        if ($request->filled('date')) {
            $query->where('date', $request->date('date'));
        }

        if ($request->filled('from')) {
            $query->where('date', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->where('date', '<=', $request->date('to'));
        }

        return response()->json($query->orderBy('date')->paginate(50));
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'template_id' => ['required', 'integer'],
            'employee_ids' => ['required', 'array'],
            'employee_ids.*' => ['integer'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $this->generator->generate(
            $data['template_id'],
            $data['employee_ids'],
            $data['start_date'],
            $data['end_date']
        );

        return response()->json([
            'message' => 'Schedules generated successfully',
        ]);
    }
}

