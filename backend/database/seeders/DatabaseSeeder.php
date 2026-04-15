<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EmployeeTypeSeeder::class,
            WorkShiftSeeder::class,
            LeaveTypeSeeder::class,
            SettingSeeder::class,
            EmployeeSeeder::class,
            EmployeeUserSyncSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
