<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\carreras;
use App\Models\cursos;

class alumnos extends Model
{
    /** @use HasFactory<\Database\Factories\AlumnosFactory> */
    use HasFactory;

    protected $fillable = ['nombre', 'correo', 'direccion', 'telefono', 'ingreso', 'carrera'];
    public function carrera()
    {
        return $this->belongsTo(carreras::class);
    }

    public function cursos()
    {
        return $this->belongsToMany(cursos::class);
    }
}
