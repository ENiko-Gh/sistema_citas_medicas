<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cita;

class CitasSeeder extends Seeder
{
    public function run()
    {
        $citas = [
            [
                'paciente_id' => 1,
                'doctor_id' => 1,
                'fecha_cita' => '2024-10-25',
                'hora_cita' => '09:00',
                'estado' => 'programada',
                'motivo' => 'Consulta general',
                'notas' => 'Primera visita'
            ],
            [
                'paciente_id' => 2,
                'doctor_id' => 2,
                'fecha_cita' => '2024-10-26',
                'hora_cita' => '10:30',
                'estado' => 'programada',
                'motivo' => 'Control pediátrico',
                'notas' => 'Control anual'
            ],
            [
                'paciente_id' => 3,
                'doctor_id' => 3,
                'fecha_cita' => '2024-10-27',
                'hora_cita' => '14:00',
                'estado' => 'programada',
                'motivo' => 'Revisión dermatológica',
                'notas' => 'Chequeo de piel'
            ],
        ];

        foreach ($citas as $cita) {
            Cita::create($cita);
        }
    }
}