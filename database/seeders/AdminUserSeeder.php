<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password123'),
                'phone' => null,
                'national_id' => null,
                'address' => null,
                'status' => 'active',
            ]
        );

        // نعطيه دور "admin" فقط
        $admin->assignRole('admin');
    }
}