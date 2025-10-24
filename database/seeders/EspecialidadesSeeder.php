<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Especialidad;

class EspecialidadesSeeder extends Seeder
{
    public function run()
    {
        $especialidades = [
            ['nombre' => 'Cardiología', 'descripcion' => 'Especialidad en enfermedades del corazón'],
            ['nombre' => 'Pediatría', 'descripcion' => 'Especialidad en cuidado de niños'],
            ['nombre' => 'Dermatología', 'descripcion' => 'Especialidad en enfermedades de la piel'],
            ['nombre' => 'Ginecología', 'descripcion' => 'Especialidad en salud femenina'],
            ['nombre' => 'Ortopedia', 'descripcion' => 'Especialidad en huesos y articulaciones'],
            ['nombre' => 'Neurología', 'descripcion' => 'Especialidad en sistema nervioso'],
        ];

        foreach ($especialidades as $especialidad) {
            Especialidad::create($especialidad);
        }
    }
}