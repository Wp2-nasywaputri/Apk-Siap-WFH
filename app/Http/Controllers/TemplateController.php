<?php

namespace App\Http\Controllers;

use App\Models\ScheduleTemplate;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = ScheduleTemplate::with('details')->paginate(20);

        return response()->json($templates);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:ASN,NON ASN'],
            'description' => ['nullable', 'string'],
            'details' => ['nullable', 'array'],
            'details.*.day_of_week' => ['required', 'string'],
            'details.*.shift_id' => ['nullable', 'integer'],
            'details.*.is_wfh' => ['nullable', 'boolean'],
            'details.*.is_off' => ['nullable', 'boolean'],
        ]);

        return DB::transaction(function () use ($data) {
            $template = ScheduleTemplate::create([
                'name' => $data['name'],
                'type' => $data['type'],
                'description' => $data['description'] ?? null,
            ]);

            foreach ($data['details'] ?? [] as $detail) {
                $template->details()->create([
                    'day_of_week' => $detail['day_of_week'],
                    'shift_id' => $detail['shift_id'] ?? null,
                    'is_wfh' => $detail['is_wfh'] ?? false,
                    'is_off' => $detail['is_off'] ?? false,
                ]);
            }

            return response()->json($template->load('details'), 201);
        });
    }

    public function show(ScheduleTemplate $scheduleTemplate)
    {
        $scheduleTemplate->load('details');

        return response()->json($scheduleTemplate);
    }

    public function update(Request $request, ScheduleTemplate $scheduleTemplate)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'type' => ['sometimes', 'required', 'in:ASN,NON ASN'],
            'description' => ['nullable', 'string'],
            'details' => ['nullable', 'array'],
            'details.*.day_of_week' => ['required_with:details', 'string'],
            'details.*.shift_id' => ['nullable', 'integer'],
            'details.*.is_wfh' => ['nullable', 'boolean'],
            'details.*.is_off' => ['nullable', 'boolean'],
        ]);

        return DB::transaction(function () use ($data, $scheduleTemplate) {
            $scheduleTemplate->update([
                'name' => $data['name'] ?? $scheduleTemplate->name,
                'type' => $data['type'] ?? $scheduleTemplate->type,
                'description' => array_key_exists('description', $data) ? $data['description'] : $scheduleTemplate->description,
            ]);

            if (array_key_exists('details', $data)) {
                $scheduleTemplate->details()->delete();

                foreach ($data['details'] ?? [] as $detail) {
                    $scheduleTemplate->details()->create([
                        'day_of_week' => $detail['day_of_week'],
                        'shift_id' => $detail['shift_id'] ?? null,
                        'is_wfh' => $detail['is_wfh'] ?? false,
                        'is_off' => $detail['is_off'] ?? false,
                    ]);
                }
            }

            return response()->json($scheduleTemplate->load('details'));
        });
    }

    public function destroy(ScheduleTemplate $scheduleTemplate)
    {
        $scheduleTemplate->delete();

        return response()->json([], 204);
    }
}

