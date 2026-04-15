<?php

namespace App\Http\Controllers;

use App\Models\ScheduleTemplate;
use App\Models\WorkShift;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ScheduleTemplatePageController extends Controller
{
    public function index()
    {
        $templates = ScheduleTemplate::with('details.shift')->paginate(20);

        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        $shifts = WorkShift::orderBy('shift_name')->get();

        return view('templates.create', compact('shifts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:ASN,NON ASN'],
            'description' => ['nullable', 'string'],
            'days' => ['nullable', 'array'],
            'days.*.shift_id' => ['nullable', 'integer'],
            'days.*.is_wfh' => ['nullable', 'boolean'],
            'days.*.is_off' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($data) {
            $template = ScheduleTemplate::create([
                'name' => $data['name'],
                'type' => $data['type'],
                'description' => $data['description'] ?? null,
            ]);

            foreach ($data['days'] ?? [] as $day => $row) {
                $shiftId = $row['shift_id'] ?? null;
                $isOff = (bool) ($row['is_off'] ?? false);

                if ($shiftId === null && !$isOff) {
                    continue;
                }

                $template->details()->create([
                    'day_of_week' => $day,
                    'shift_id' => $shiftId,
                    'is_wfh' => (bool) ($row['is_wfh'] ?? false),
                    'is_off' => $isOff,
                ]);
            }
        });

        return redirect()->route('templates.index');
    }

    public function edit(ScheduleTemplate $template)
    {
        $template->load('details');
        $shifts = WorkShift::orderBy('shift_name')->get();
        $details = $template->details->keyBy('day_of_week');

        return view('templates.edit', compact('template', 'shifts', 'details'));
    }

    public function update(Request $request, ScheduleTemplate $template)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:ASN,NON ASN'],
            'description' => ['nullable', 'string'],
            'days' => ['nullable', 'array'],
            'days.*.shift_id' => ['nullable', 'integer'],
            'days.*.is_wfh' => ['nullable', 'boolean'],
            'days.*.is_off' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($data, $template) {
            $template->update([
                'name' => $data['name'],
                'type' => $data['type'],
                'description' => $data['description'] ?? null,
            ]);

            $template->details()->delete();

            foreach ($data['days'] ?? [] as $day => $row) {
                $shiftId = $row['shift_id'] ?? null;
                $isOff = (bool) ($row['is_off'] ?? false);

                if ($shiftId === null && !$isOff) {
                    continue;
                }

                $template->details()->create([
                    'day_of_week' => $day,
                    'shift_id' => $shiftId,
                    'is_wfh' => (bool) ($row['is_wfh'] ?? false),
                    'is_off' => $isOff,
                ]);
            }
        });

        return redirect()->route('templates.index');
    }

    public function destroy(ScheduleTemplate $template)
    {
        $template->delete();

        return redirect()->route('templates.index');
    }
}

