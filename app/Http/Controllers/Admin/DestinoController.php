<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDestinoRequest;
use App\Http\Requests\UpdateDestinoRequest;
use App\Models\Destino;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DestinoController extends Controller
{
    public function index(): View
    {
        $destinos = Destino::query()->orderBy('nombre')->paginate(15);

        return view('admin.destinos.index', compact('destinos'));
    }

    public function show(Destino $destino): View
    {
        return view('admin.destinos.show', compact('destino'));
    }

    public function create(): View
    {
        return view('admin.destinos.create');
    }

    public function store(StoreDestinoRequest $request): RedirectResponse
    {
        Destino::query()->create($request->safe()->only(['nombre', 'ciudad', 'pais', 'direccion']));

        return redirect()->route('admin.destinos.index')
            ->with('status', __('Destino created.'));
    }

    public function edit(Destino $destino): View
    {
        return view('admin.destinos.edit', compact('destino'));
    }

    public function update(UpdateDestinoRequest $request, Destino $destino): RedirectResponse
    {
        $destino->update($request->safe()->only(['nombre', 'ciudad', 'pais', 'direccion']));

        return redirect()->route('admin.destinos.index')
            ->with('status', __('Destino updated.'));
    }
}
