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
            'Masuk Terlambat > 2 Jam',
            'Lupa Absen Masuk',
            'Lupa Absen Pulang',
        ];

        foreach ($types as $name) {
            LeaveType::firstOrCreate(['name' => $name]);
        }
    }
}
