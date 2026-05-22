<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (LeaveType::DEFAULT_NAMES as $name) {
            LeaveType::firstOrCreate(['name' => $name]);
        }
    }
}
