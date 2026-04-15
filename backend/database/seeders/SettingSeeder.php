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
    }
}
