<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    use HasFactory;

    protected $table = 'especialidades'; // Especificar nombre de tabla

    protected $fillable = ['nombre', 'descripcion'];

    public function doctores()
    {
        return $this->hasMany(Doctor::class);
    }
}