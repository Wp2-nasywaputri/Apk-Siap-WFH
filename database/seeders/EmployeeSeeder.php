<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\EmployeeType;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $asnType = EmployeeType::firstWhere('name', 'ASN');
        $nonAsnType = EmployeeType::firstWhere('name', 'NON ASN');

        if ($asnType) {
            Employee::firstOrCreate(
                ['nik' => '3271234567890001'],
                [
                    'name' => 'Pegawai ASN Contoh',
                    'nip' => '198001012005011001',
                    'employee_type_id' => $asnType->id,
                    'position' => 'Staf',
                    'work_unit' => 'Sekretariat',
                    'phone' => '081234567890',
                    'email' => 'asn@example.com',
                    'address' => 'Majalengka',
                    'status' => 'active',
                    'join_date' => now()->subYears(5)->toDateString(),
                ]
            );
        }

        if ($nonAsnType) {
            Employee::firstOrCreate(
                ['nik' => '3271234567890002'],
                [
                    'name' => 'Pegawai Non ASN Contoh',
                    'nip' => null,
                    'employee_type_id' => $nonAsnType->id,
                    'position' => 'Tenaga Pendukung',
                    'work_unit' => 'Sekretariat',
                    'phone' => '081298765432',
                    'email' => 'nonasn@example.com',
                    'address' => 'Majalengka',
                    'status' => 'active',
                    'join_date' => now()->subYears(2)->toDateString(),
                ]
            );
        }
    }
}

