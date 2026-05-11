<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\MealAllowanceSetting;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Schema;

class SettingPageController extends Controller
{
    public function performance()
    {
        $keys = [
            'max_overtime_minutes_per_day',
            'max_overtime_days_per_year',
            'tl1_start_minutes',
            'tl1_end_minutes',
            'tl2_start_minutes',
            'tl2_end_minutes',
            'tl3_start_minutes',
            'tl1_penalty_percent',
            'tl2_penalty_percent',
            'tl3_penalty_percent',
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
        $mealSettings = MealAllowanceSetting::orderBy('tipe_asn')->orderBy('golongan')->get();
        $hasOvertimeHourlyAmountColumn = Schema::hasColumn('meal_allowance_settings', 'overtime_hourly_amount');

        return view('settings.performance', compact('settings', 'mealSettings', 'hasOvertimeHourlyAmountColumn'));
    }

    public function updatePerformance(Request $request)
    {
        $data = $request->validate([
            'max_overtime_minutes_per_day' => ['required', 'integer', 'min:0'],
            'max_overtime_days_per_year' => ['required', 'integer', 'min:0'],
            'tl1_start_minutes' => ['required', 'integer', 'min:1'],
            'tl1_end_minutes' => ['required', 'integer', 'min:1'],
            'tl2_start_minutes' => ['required', 'integer', 'min:1'],
            'tl2_end_minutes' => ['required', 'integer', 'min:1'],
            'tl3_start_minutes' => ['required', 'integer', 'min:1'],
            'tl1_penalty_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'tl2_penalty_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'tl3_penalty_percent' => ['required', 'numeric', 'min:0', 'max:100'],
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
            
            // Meal Allowance Settings
            'meal_settings' => ['nullable', 'array'],
            'meal_settings.*.tipe_asn' => ['nullable', 'string'],
            'meal_settings.*.golongan' => ['nullable', 'string'],
            'meal_settings.*.amount' => ['required', 'numeric', 'min:0'],
            'meal_settings.*.overtime_hourly_amount' => ['nullable', 'numeric', 'min:0'],
            'meal_settings.*.deductible_statuses' => ['nullable', 'array'],
        ]);

        $settingsData = collect($data)->except(['meal_settings'])->all();
        foreach ($settingsData as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) $value]
            );
        }

        // Update Meal Allowance Settings
        if (isset($data['meal_settings'])) {
            // Simple approach: delete and re-insert for meal settings
            MealAllowanceSetting::truncate();
            $hasOvertimeHourlyAmountColumn = Schema::hasColumn('meal_allowance_settings', 'overtime_hourly_amount');
            foreach ($data['meal_settings'] as $mealData) {
                $payload = [
                    'tipe_asn' => $mealData['tipe_asn'] ?? null,
                    'golongan' => $mealData['golongan'] ?? null,
                    'amount' => $mealData['amount'],
                    'deductible_statuses' => $mealData['deductible_statuses'] ?? [],
                ];
                if ($hasOvertimeHourlyAmountColumn) {
                    $payload['overtime_hourly_amount'] = $mealData['overtime_hourly_amount'] ?? 0;
                }
                MealAllowanceSetting::create($payload);
            }
        }

        return redirect()->route('settings.performance')->with('status', 'Pengaturan berhasil diperbarui.');
    }
}
