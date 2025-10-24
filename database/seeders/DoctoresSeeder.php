<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctoresSeeder extends Seeder
{
    public function run()
    {
        $doctores = [
            [
                'nombre' => 'Carlos',
                'apellido' => 'García',
                'especialidad_id' => 1,
                'telefono' => '555-0101',
                'email' => 'carlos.garcia@clinica.com',
                'licencia' => 'LIC-001'
            ],
            [
                'nombre' => 'Ana',
                'apellido' => 'Martínez',
                'especialidad_id' => 2,
                'telefono' => '555-0102',
                'email' => 'ana.martinez@clinica.com',
                'licencia' => 'LIC-002'
            ],
            [
                'nombre' => 'Roberto',
                'apellido' => 'López',
                'especialidad_id' => 3,
                'telefono' => '555-0103',
                'email' => 'roberto.lopez@clinica.com',
                'licencia' => 'LIC-003'
            ],
        ];

        foreach ($doctores as $doctor) {
            Doctor::create($doctor);
        }
    }
}