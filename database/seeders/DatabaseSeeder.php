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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'surname' => 'Kairos',
            'email' => 'admin@kairos.com',
            'department' => 'DSW',
            'role' => 'admin',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        User::factory()->create([
            'name' => 'Usuario',
            'surname' => 'Prueba',
            'email' => 'user@kairos.com',
            'department' => 'DEW',
            'role' => 'usuario',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);
    }
}
