<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(
            ['key' => 'wfh_radius_meters'],
            ['value' => '100']
        );

        Setting::firstOrCreate(
            ['key' => 'wfh_tracking_interval_minutes'],
            ['value' => '5']
        );

        Setting::firstOrCreate(
            ['key' => 'office_latitude'],
            ['value' => null]
        );

        Setting::firstOrCreate(
            ['key' => 'office_longitude'],
            ['value' => null]
        );

        Setting::firstOrCreate(
            ['key' => 'late_penalty_per_minute'],
            ['value' => '1000']
        );

        Setting::firstOrCreate(
            ['key' => 'allowed_late_compensation_minutes'],
            ['value' => '120']
        );

        Setting::firstOrCreate(
            ['key' => 'max_overtime_minutes_per_day'],
            ['value' => '240']
        );

        Setting::firstOrCreate(
            ['key' => 'penalty_percent_late'],
            ['value' => '1']
        );

        Setting::firstOrCreate(
            ['key' => 'penalty_percent_early_leave'],
            ['value' => '1']
        );

        Setting::firstOrCreate(
            ['key' => 'penalty_percent_missing_attendance'],
            ['value' => '2']
        );

        Setting::firstOrCreate(
            ['key' => 'penalty_percent_alpa'],
            ['value' => '5']
        );

        Setting::firstOrCreate(['key' => 'asn_tl1_start'], ['value' => '08:31']);
        Setting::firstOrCreate(['key' => 'asn_tl1_end'], ['value' => '09:00']);
        Setting::firstOrCreate(['key' => 'asn_tl2_start'], ['value' => '09:01']);
        Setting::firstOrCreate(['key' => 'asn_tl2_end'], ['value' => '09:30']);
        Setting::firstOrCreate(['key' => 'asn_tl3_start'], ['value' => '09:31']);
        Setting::firstOrCreate(['key' => 'asn_tl1_percent'], ['value' => '0.5']);
        Setting::firstOrCreate(['key' => 'asn_tl2_percent'], ['value' => '1.25']);
        Setting::firstOrCreate(['key' => 'asn_tl3_percent'], ['value' => '2.5']);

        Setting::firstOrCreate(['key' => 'early_leave_threshold_1_minutes'], ['value' => '30']);
        Setting::firstOrCreate(['key' => 'early_leave_threshold_2_minutes'], ['value' => '60']);
        Setting::firstOrCreate(['key' => 'early_leave_percent_1'], ['value' => '0.5']);
        Setting::firstOrCreate(['key' => 'early_leave_percent_2'], ['value' => '1.25']);
        Setting::firstOrCreate(['key' => 'early_leave_percent_3'], ['value' => '2.5']);

        Setting::firstOrCreate(['key' => 'missing_attendance_percent'], ['value' => '2.5']);
        Setting::firstOrCreate(['key' => 'alpa_percent'], ['value' => '5']);

        Setting::firstOrCreate(['key' => 'sick_free_days'], ['value' => '7']);
        Setting::firstOrCreate(['key' => 'sick_percent_day_8_15'], ['value' => '10']);
        Setting::firstOrCreate(['key' => 'sick_percent_day_16_30'], ['value' => '15']);
        Setting::firstOrCreate(['key' => 'sick_percent_over_30'], ['value' => '50']);
        Setting::firstOrCreate(['key' => 'sick_extra_percent_per_5_days_after_30'], ['value' => '1.5']);

        Setting::firstOrCreate(['key' => 'cuti_ltn_percent'], ['value' => '100']);
    }
}
