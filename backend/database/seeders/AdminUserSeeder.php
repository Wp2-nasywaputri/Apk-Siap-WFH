<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kankerry@gmail.com'],
            [
                'name' => 'Admin Bawaslu',
                'user_type' => 'superadmin',
                'password' => 'visitek19',
            ]
        );
    }
}
