<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'Admin'],
            [
                'name'     => 'Administrator',
                'username' => 'Admin',
                'email'    => 'admin@payroll.local',
                'password' => Hash::make('Admin'),
                'role'     => 'admin',
                'theme'    => 'light',
            ]
        );
    }
}
