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
            'Sakit Karena Keguguran',
            'Izin',
            'Pulang Cepat',
            'Tanpa Keterangan',
            'Masuk Terlambat > 2 Jam',
            'Lupa Absen Masuk',
            'Lupa Absen Pulang',
            'Tidak Terbaca Sistem',
            'Mangkir Absen',
            'Cuti Biasa',
            'Cuti di Luar Tanggungan Negara',
        ];

        foreach ($types as $name) {
            LeaveType::firstOrCreate(['name' => $name]);
        }
    }
}
