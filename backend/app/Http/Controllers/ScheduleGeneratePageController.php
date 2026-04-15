<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\ScheduleGeneratorService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ScheduleGeneratePageController extends Controller
{
    protected ScheduleGeneratorService $generator;

    public function __construct(ScheduleGeneratorService $generator)
    {
        $this->generator = $generator;
    }

    public function index(Request $request)
    {
        $now = Carbon::now();

        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);

        return view('schedule.generate', compact('year', 'month'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $year = (int) $data['year'];
        $month = (int) $data['month'];

        $start = Carbon::create($year, $month, 1)->toDateString();
        $end = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();

        $employees = Employee::where('status', 'active')
            ->whereNotNull('schedule_template_id')
            ->get()
            ->groupBy('schedule_template_id');

        foreach ($employees as $templateId => $group) {
            $ids = $group->pluck('id')->all();

            $this->generator->generate((int) $templateId, $ids, $start, $end);
        }

        return redirect()
            ->route('schedule.generate.index', ['year' => $year, 'month' => $month]);
    }
}

