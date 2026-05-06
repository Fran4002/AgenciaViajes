<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'direccion', 'capacidad', 'tipo'])]
class Hospedaje extends Model
{
    public const string TIPO_HOTEL = 'hotel';

    public const string TIPO_HOSTAL = 'hostal';

    public const string TIPO_CASA = 'casa';
}
