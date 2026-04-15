<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingPageController extends Controller
{
    public function performance()
    {
        $keys = [
            'penalty_percent_late',
            'penalty_percent_early_leave',
            'penalty_percent_missing_attendance',
            'penalty_percent_alpa',
            'allowed_late_compensation_minutes',
            'max_overtime_minutes_per_day',
        ];

        $settings = Setting::whereIn('key', $keys)->get()->keyBy('key');

        return view('settings.performance', compact('settings'));
    }

    public function updatePerformance(Request $request)
    {
        $data = $request->validate([
            'penalty_percent_late' => ['required', 'numeric', 'min:0'],
            'penalty_percent_early_leave' => ['required', 'numeric', 'min:0'],
            'penalty_percent_missing_attendance' => ['required', 'numeric', 'min:0'],
            'penalty_percent_alpa' => ['required', 'numeric', 'min:0'],
            'allowed_late_compensation_minutes' => ['required', 'integer', 'min:0'],
            'max_overtime_minutes_per_day' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) $value]
            );
        }

        return redirect()->route('settings.performance');
    }
}

