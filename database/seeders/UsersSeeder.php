<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@test.com'], // Buscar por email
            [
                'name' => 'Admin',
                'password' => bcrypt('password123'), // pon el que quieras
            ]
        );
    }
}
