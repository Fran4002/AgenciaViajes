<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'transporte_id', 'destino_id', 'hospedaje_id', 'inicio', 'fin', 'tipo', 'subtotal'])]
class Viaje extends Model
{
    public const string TIPO_NORMAL = 'normal';

    public const string TIPO_REDONDO = 'redondo';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transporte(): BelongsTo
    {
        return $this->belongsTo(Transporte::class);
    }

    public function destino(): BelongsTo
    {
        return $this->belongsTo(Destino::class);
    }

    public function hospedaje(): BelongsTo
    {
        return $this->belongsTo(Hospedaje::class);
    }

    protected function casts(): array
    {
        return [
            'inicio' => 'date',
            'fin' => 'date',
            'subtotal' => 'decimal:2',
        ];
    }
}
