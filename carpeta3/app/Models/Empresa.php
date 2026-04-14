<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['nom_empresa', 'nif_cif', 'adreca', 'ciutat', 'codi_postal', 'provincia', 'nombre_cotxes', 'telefon', 'correu_electronic', 'data_creacio', 'persona_contacte', 'valoracio', 'activa', 'tipus_empresa'])]
class Empresa extends Model
{
    protected $casts = [
        'data_creacio' => 'date',
        'activa' => 'boolean',
        'valoracio' => 'float',
    ];
}
