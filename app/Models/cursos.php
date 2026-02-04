<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\alumnos;

class cursos extends Model
{
    /** @use HasFactory<\Database\Factories\CursosFactory> */
    use HasFactory;

     protected $fillable = ['nombre_curso', 'codigo_curso', 'detalle'];

     public function alumnos()
    {
        return $this->belongsToMany(alumnos::class);
    }
}
