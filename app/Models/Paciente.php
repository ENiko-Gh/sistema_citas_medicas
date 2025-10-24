<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $table = 'pacientes'; // Especificar nombre de tabla

    protected $fillable = [
        'nombre', 'apellido', 'fecha_nacimiento', 'telefono', 'email', 'direccion'
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    public function historialMedico()
    {
        return $this->hasOne(HistorialMedico::class);
    }

    public function tratamientos()
    {
        return $this->hasMany(Tratamiento::class);
    }
}