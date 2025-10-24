<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $table = 'doctores'; // Especificar nombre de tabla

    protected $fillable = [
        'nombre', 'apellido', 'especialidad_id', 'telefono', 'email', 'licencia'
    ];

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class);
    }

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    public function consultorio()
    {
        return $this->hasOne(Consultorio::class);
    }
}