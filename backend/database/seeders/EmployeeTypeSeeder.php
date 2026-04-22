<?php

namespace Database\Seeders;

use App\Models\EmployeeType;
use Illuminate\Database\Seeder;

class EmployeeTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'ASN',
            'NON ASN',
            'SECURITY',
        ];

        foreach ($types as $type) {
            EmployeeType::firstOrCreate(['name' => $type]);
        }
    }
}
