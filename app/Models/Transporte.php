<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tipo', 'placa', 'capacidad'])]
class Transporte extends Model
{
    public const string TIPO_CAMION_URBANO = 'camion_urbano';

    public const string TIPO_AVION = 'avion';
}
