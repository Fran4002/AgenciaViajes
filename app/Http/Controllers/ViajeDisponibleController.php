<?php

namespace App\Http\Controllers;

use App\Models\Viaje;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ViajeDisponibleController extends Controller
{
    public function index(): View
    {
        $viajes = Viaje::query()
            ->with(['user', 'destino', 'transporte', 'hospedaje'])
            ->orderBy('inicio')
            ->paginate(12);

        return view('viajes.disponibles', compact('viajes'));
    }

    public function store(Viaje $viaje): RedirectResponse
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        if ($viaje->user_id === $user->id) {
            return redirect()->route('viajes.disponibles')
                ->withErrors([__('Ese viaje ya es tuyo.')]);
        }

        $alreadyTaken = Viaje::query()
            ->where('user_id', $user->id)
            ->where('transporte_id', $viaje->transporte_id)
            ->where('destino_id', $viaje->destino_id)
            ->where('hospedaje_id', $viaje->hospedaje_id)
            ->whereDate('inicio', $viaje->inicio)
            ->whereDate('fin', $viaje->fin)
            ->where('tipo', $viaje->tipo)
            ->exists();

        if ($alreadyTaken) {
            return redirect()->route('home')
                ->with('status', __('Ya habias tomado este viaje.'));
        }

        Viaje::query()->create([
            'user_id' => $user->id,
            'transporte_id' => $viaje->transporte_id,
            'destino_id' => $viaje->destino_id,
            'hospedaje_id' => $viaje->hospedaje_id,
            'inicio' => $viaje->inicio,
            'fin' => $viaje->fin,
            'tipo' => $viaje->tipo,
            'subtotal' => $viaje->subtotal,
        ]);

        return redirect()->route('home')
            ->with('status', __('Viaje agregado a tu lista.'));
    }
}
