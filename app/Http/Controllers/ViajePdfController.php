<?php

namespace App\Http\Controllers;

use App\Models\Viaje;
use App\Support\SimplePdf;
use Illuminate\Http\Response;

class ViajePdfController extends Controller
{
    public function __invoke(Viaje $viaje): Response
    {
        $user = auth()->user();

        abort_unless($user !== null, 403);

        if (! $user->isAdmin() && $viaje->user_id !== $user->id) {
            abort(403);
        }

        $viaje->loadMissing(['user', 'transporte', 'destino', 'hospedaje']);

        $lines = [
            sprintf('Viaje #%d', $viaje->id),
            sprintf('Cliente: %s', $viaje->user->name),
            sprintf('Tipo: %s', $viaje->tipo),
            sprintf('Inicio: %s', $viaje->inicio?->format('Y-m-d') ?? 'N/A'),
            sprintf('Fin: %s', $viaje->fin?->format('Y-m-d') ?? 'N/A'),
            sprintf('Subtotal: $%s', number_format((float) $viaje->subtotal, 2)),
            '',
            'Destino',
            sprintf('Nombre: %s', $viaje->destino->nombre),
            sprintf('Ciudad: %s', $viaje->destino->ciudad),
            sprintf('Pais: %s', $viaje->destino->pais),
            sprintf('Direccion: %s', $viaje->destino->direccion),
            '',
            'Transporte',
            sprintf('Tipo: %s', $viaje->transporte->tipo),
            sprintf('Placa: %s', $viaje->transporte->placa),
            sprintf('Capacidad: %d', $viaje->transporte->capacidad),
            '',
            'Hospedaje',
            sprintf('Nombre: %s', $viaje->hospedaje->nombre),
            sprintf('Tipo: %s', $viaje->hospedaje->tipo),
            sprintf('Direccion: %s', $viaje->hospedaje->direccion),
            sprintf('Capacidad: %d', $viaje->hospedaje->capacidad),
        ];

        $filename = sprintf('viaje-%d.pdf', $viaje->id);

        return response(SimplePdf::fromLines($lines), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
        ]);
    }
}
