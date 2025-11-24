<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ejecutar seeders personalizados
        $this->call([
            RolesSeeder::class,
            UsersSeeder::class,
        ]);

        // (Este puedes borrarlo si ya no lo necesitas)
        // User::factory(10)->create();

        // Ejemplo de usuario de prueba (opcional)
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
