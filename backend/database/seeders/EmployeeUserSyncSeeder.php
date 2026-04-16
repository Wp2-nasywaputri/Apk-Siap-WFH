<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmployeeUserSyncSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::query()
            ->whereNotNull('nik')
            ->orWhereNotNull('nip')
            ->get();

        foreach ($employees as $employee) {
            $identity = $employee->nip ?: $employee->nik;

            if (! $identity) {
                continue;
            }

            $email = $identity.'@wfh.local';

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $employee->name,
                    'user_type' => 'employee',
                    'password' => '123',
                ]
            );

            if ($employee->email !== $email) {
                $employee->email = $email;
                $employee->save();
            }
        }
    }
}
