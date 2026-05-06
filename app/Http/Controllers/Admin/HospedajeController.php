<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHospedajeRequest;
use App\Http\Requests\UpdateHospedajeRequest;
use App\Models\Hospedaje;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HospedajeController extends Controller
{
    public function index(): View
    {
        $hospedajes = Hospedaje::query()->orderBy('nombre')->paginate(15);

        return view('admin.hospedajes.index', compact('hospedajes'));
    }

    public function show(Hospedaje $hospedaje): View
    {
        return view('admin.hospedajes.show', compact('hospedaje'));
    }

    public function create(): View
    {
        return view('admin.hospedajes.create');
    }

    public function store(StoreHospedajeRequest $request): RedirectResponse
    {
        Hospedaje::query()->create($request->safe()->only(['nombre', 'direccion', 'capacidad', 'tipo']));

        return redirect()->route('admin.hospedajes.index')
            ->with('status', __('Hospedaje created.'));
    }

    public function edit(Hospedaje $hospedaje): View
    {
        return view('admin.hospedajes.edit', compact('hospedaje'));
    }

    public function update(UpdateHospedajeRequest $request, Hospedaje $hospedaje): RedirectResponse
    {
        $hospedaje->update($request->safe()->only(['nombre', 'direccion', 'capacidad', 'tipo']));

        return redirect()->route('admin.hospedajes.index')
            ->with('status', __('Hospedaje updated.'));
    }
}
