<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['nombre_campeonato', 'nivel_participante', 'ubicacion', 'fecha_inicio', 'inscritos_maximos', 'cuota_inscripcion', 'fondo_premios', 'es_oficial', 'numero_rondas', 'ritmo_juego', 'elo_minimo', 'email_organizador'])]
class Campionat extends Model
{
    use HasFactory;
    protected $casts = [
        'fecha_inicio' => 'date',
        'es_oficial' => 'boolean',
        'cuota_inscripcion' => 'float',
        'fondo_premios' => 'float',
    ];
}
