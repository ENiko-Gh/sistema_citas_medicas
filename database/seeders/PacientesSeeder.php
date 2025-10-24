<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paciente;

class PacientesSeeder extends Seeder
{
    public function run()
    {
        $pacientes = [
            [
                'nombre' => 'María',
                'apellido' => 'Rodríguez',
                'fecha_nacimiento' => '1985-03-15',
                'telefono' => '555-0201',
                'email' => 'maria.rodriguez@email.com',
                'direccion' => 'Av. Principal 123'
            ],
            [
                'nombre' => 'José',
                'apellido' => 'Hernández',
                'fecha_nacimiento' => '1978-07-22',
                'telefono' => '555-0202',
                'email' => 'jose.hernandez@email.com',
                'direccion' => 'Calle Secundaria 456'
            ],
            [
                'nombre' => 'Laura',
                'apellido' => 'Gómez',
                'fecha_nacimiento' => '1990-11-30',
                'telefono' => '555-0203',
                'email' => 'laura.gomez@email.com',
                'direccion' => 'Boulevard Norte 789'
            ],
        ];

        foreach ($pacientes as $paciente) {
            Paciente::create($paciente);
        }
    }
}