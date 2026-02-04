<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\alumnos;

class carreras extends Model
{
    /** @use HasFactory<\Database\Factories\CarrerasFactory> */
    use HasFactory;

     protected $fillable = ['nombre_carrera', 'codigo_carrera', 'detalle'];

     public function alumnos()
    {
        return $this->hasMany(alumnos::class);
    }
}
