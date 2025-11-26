<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        Role::updateOrCreate(
            ['name' => 'admin', 'guard_name' => 'web']
        );

        Role::updateOrCreate(
            ['name' => 'staff', 'guard_name' => 'web']
        );

        Role::updateOrCreate(
            ['name' => 'client', 'guard_name' => 'web']
        );
    }
}
