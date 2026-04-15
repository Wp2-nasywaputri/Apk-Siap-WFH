<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'Sakit',
            'Izin',
            'Pulang Cepat',
            'Tanpa Keterangan',
        ];

        foreach ($types as $name) {
            LeaveType::firstOrCreate(['name' => $name]);
        }
    }
}

