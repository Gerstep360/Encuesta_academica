<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::create([
            'nombre' => 'Administrador',
            'email' => 'admin@encuestas.com',
            'password' => Hash::make('123456'),
            'rol' => 'direccion'
        ]);

        Usuario::create([
            'nombre' => 'Docente Prueba',
            'email' => 'docente@encuestas.com',
            'password' => Hash::make('123456'),
            'rol' => 'docente'
        ]);

        Usuario::create([
            'nombre' => 'Estudiante Prueba',
            'email' => 'estudiante@encuestas.com',
            'password' => Hash::make('123456'),
            'rol' => 'estudiante'
        ]);
    }
}
