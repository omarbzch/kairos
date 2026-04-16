<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Resource;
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
        // Usuarios
        User::updateOrCreate(
            ['email' => 'admin@kairos.com'],
            [
                'name' => 'Admin',
                'surname' => 'Kairos',
                'department' => 'DSW',
                'role' => 'admin',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@kairos.com'],
            [
                'name' => 'Usuario',
                'surname' => 'Prueba',
                'department' => 'DEW',
                'role' => 'usuario',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );

        // Recursos
        $recursos = [
            [
                'nombreRecurso' => 'Aula 101 - Informática',
                'tipoRecurso' => 'Aula',
                'cantidad' => 1,
            ],
            [
                'nombreRecurso' => 'Salon de Actos',
                'tipoRecurso' => 'Aula',
                'cantidad' => 1,
            ],
            [
                'nombreRecurso' => 'Carrito Portátiles A (30 unidades)',
                'tipoRecurso' => 'Portatiles',
                'cantidad' => 30,
            ],
            [
                'nombreRecurso' => 'Carrito Portátiles B (20 unidades)',
                'tipoRecurso' => 'Portatiles',
                'cantidad' => 20,
            ],
            [
                'nombreRecurso' => 'Aula de videojuegos',
                'tipoRecurso' => 'Aula',
                'cantidad' => 1,
            ],
            [
                'nombreRecurso' => 'Kit Realidad Virtual',
                'tipoRecurso' => 'RealidadVirtual',
                'cantidad' => 2,
            ],
        ];

        foreach ($recursos as $recurso) {
            Resource::updateOrCreate(
                ['nombreRecurso' => $recurso['nombreRecurso']],
                $recurso
            );
        }
    }
}
