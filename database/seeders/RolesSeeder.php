<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $roles = ['admin', 'staff', 'client'];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role],   // Buscar por name
                ['name' => $role]    // Si no existe, lo crea
            );
        }
    }
}
