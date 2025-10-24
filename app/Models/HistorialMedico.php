<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialMedico extends Model
{
    use HasFactory;

    protected $table = 'historial_medico';

    protected $fillable = [
        'paciente_id', 'alergias', 'enfermedades_cronicas', 'cirugias_previas', 
        'medicamentos_actuales', 'notas_adicionales'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function tratamientos()
    {
        return $this->hasMany(Tratamiento::class);
    }
}