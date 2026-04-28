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
            'PPPK',
            'PRAMUBAKTI',
            'SECURITY',
            'KOMISIONER',
        ];

        foreach ($types as $type) {
            \App\Models\EmployeeType::updateOrCreate(['name' => $type]);
        }

        $pramubakti = \App\Models\EmployeeType::where('name', 'PRAMUBAKTI')->first();

        // Move existing employees with old types to PRAMUBAKTI first
        \App\Models\Employee::whereHas('type', function ($q) use ($types) {
            $q->whereNotIn('name', $types);
        })->update(['employee_type_id' => $pramubakti->id]);

        // Cleanup old types that are not in the list
        \App\Models\EmployeeType::whereNotIn('name', $types)->delete();
    }
}
