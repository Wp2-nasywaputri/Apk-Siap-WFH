<?php

namespace Database\Seeders;

use App\Models\WorkShift;
use Illuminate\Database\Seeder;

class WorkShiftSeeder extends Seeder
{
    public function run(): void
    {
        WorkShift::firstOrCreate(
            ['shift_name' => 'Shift Pagi'],
            [
                'check_in_time' => '08:00:00',
                'check_out_time' => '16:30:00',
                'late_tolerance_minutes' => 15,
                'overtime_start_time' => '16:31:00',
            ]
        );

        WorkShift::firstOrCreate(
            ['shift_name' => 'Shift Siang'],
            [
                'check_in_time' => '13:00:00',
                'check_out_time' => '21:00:00',
                'late_tolerance_minutes' => 15,
                'overtime_start_time' => '21:01:00',
            ]
        );
    }
}

