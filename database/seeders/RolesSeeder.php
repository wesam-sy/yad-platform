<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'admin',
            'donor',
            'beneficiary',
            'case_worker',
            'partner',   // ← أضف هذا الدور الجديد
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        echo "Roles created successfully.\n";
    }
}