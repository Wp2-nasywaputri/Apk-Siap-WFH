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
            'max_overtime_minutes_per_day',
            'asn_tl1_start',
            'asn_tl1_end',
            'asn_tl2_start',
            'asn_tl2_end',
            'asn_tl3_start',
            'asn_tl1_percent',
            'asn_tl2_percent',
            'asn_tl3_percent',
            'early_leave_threshold_1_minutes',
            'early_leave_threshold_2_minutes',
            'early_leave_percent_1',
            'early_leave_percent_2',
            'early_leave_percent_3',
            'missing_attendance_percent',
            'alpa_percent',
            'sick_free_days',
            'sick_percent_day_8_15',
            'sick_percent_day_16_30',
            'sick_percent_over_30',
            'sick_extra_percent_per_5_days_after_30',
            'cuti_ltn_percent',
        ];

        $settings = Setting::whereIn('key', $keys)->get()->keyBy('key');

        return view('settings.performance', compact('settings'));
    }

    public function updatePerformance(Request $request)
    {
        $data = $request->validate([
            'max_overtime_minutes_per_day' => ['required', 'integer', 'min:0'],
            'asn_tl1_start' => ['required', 'date_format:H:i'],
            'asn_tl1_end' => ['required', 'date_format:H:i'],
            'asn_tl2_start' => ['required', 'date_format:H:i'],
            'asn_tl2_end' => ['required', 'date_format:H:i'],
            'asn_tl3_start' => ['required', 'date_format:H:i'],
            'asn_tl1_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'asn_tl2_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'asn_tl3_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'early_leave_threshold_1_minutes' => ['required', 'integer', 'min:1'],
            'early_leave_threshold_2_minutes' => ['required', 'integer', 'min:1'],
            'early_leave_percent_1' => ['required', 'numeric', 'min:0', 'max:100'],
            'early_leave_percent_2' => ['required', 'numeric', 'min:0', 'max:100'],
            'early_leave_percent_3' => ['required', 'numeric', 'min:0', 'max:100'],
            'missing_attendance_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'alpa_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'sick_free_days' => ['required', 'integer', 'min:0'],
            'sick_percent_day_8_15' => ['required', 'numeric', 'min:0', 'max:100'],
            'sick_percent_day_16_30' => ['required', 'numeric', 'min:0', 'max:100'],
            'sick_percent_over_30' => ['required', 'numeric', 'min:0', 'max:100'],
            'sick_extra_percent_per_5_days_after_30' => ['required', 'numeric', 'min:0', 'max:100'],
            'cuti_ltn_percent' => ['required', 'numeric', 'min:0', 'max:100'],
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
