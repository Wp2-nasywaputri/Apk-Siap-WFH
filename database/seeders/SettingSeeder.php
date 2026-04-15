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
            ['key' => 'late_penalty_per_minute'],
            ['value' => '1000']
        );
    }
}

