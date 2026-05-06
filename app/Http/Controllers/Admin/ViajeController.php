<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreViajeRequest;
use App\Models\Destino;
use App\Models\Hospedaje;
use App\Models\Transporte;
use App\Models\User;
use App\Models\Viaje;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ViajeController extends Controller
{
    public function index(): View
    {
        $viajes = Viaje::query()
            ->with(['user', 'destino', 'transporte', 'hospedaje'])
            ->orderByDesc('inicio')
            ->paginate(15);

        return view('admin.viajes.index', compact('viajes'));
    }

    public function create(): View
    {
        $users = User::query()
            ->where('role', User::ROLE_USER)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
        $transportes = Transporte::query()->orderBy('tipo')->orderBy('placa')->get();
        $destinos = Destino::query()->orderBy('nombre')->get();
        $hospedajes = Hospedaje::query()->orderBy('nombre')->get();

        return view('admin.viajes.create', compact('users', 'transportes', 'destinos', 'hospedajes'));
    }

    public function store(StoreViajeRequest $request): RedirectResponse
    {
        Viaje::query()->create($request->safe()->only([
            'user_id',
            'transporte_id',
            'destino_id',
            'hospedaje_id',
            'inicio',
            'fin',
            'tipo',
            'subtotal',
        ]));

        return redirect()->route('admin.viajes.index')
            ->with('status', __('Viaje created.'));
    }
}
