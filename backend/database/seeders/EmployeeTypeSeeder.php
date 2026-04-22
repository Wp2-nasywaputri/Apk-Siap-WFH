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
            'PRAMUBAKTI',
            'SECURITY',
        ];

        foreach ($types as $type) {
            EmployeeType::updateOrCreate(['name' => $type]);
        }
        
        // Cleanup old types that are not in the list
        EmployeeType::whereNotIn('name', $types)->delete();
    }
}
