<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransporteRequest;
use App\Http\Requests\UpdateTransporteRequest;
use App\Models\Transporte;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransporteController extends Controller
{
    public function index(): View
    {
        $transportes = Transporte::query()->orderBy('placa')->paginate(15);

        return view('admin.transportes.index', compact('transportes'));
    }

    public function show(Transporte $transporte): View
    {
        return view('admin.transportes.show', compact('transporte'));
    }

    public function create(): View
    {
        return view('admin.transportes.create');
    }

    public function store(StoreTransporteRequest $request): RedirectResponse
    {
        Transporte::query()->create($request->safe()->only(['tipo', 'placa', 'capacidad']));

        return redirect()->route('admin.transportes.index')
            ->with('status', __('Transporte created.'));
    }

    public function edit(Transporte $transporte): View
    {
        return view('admin.transportes.edit', compact('transporte'));
    }

    public function update(UpdateTransporteRequest $request, Transporte $transporte): RedirectResponse
    {
        $transporte->update($request->safe()->only(['tipo', 'placa', 'capacidad']));

        return redirect()->route('admin.transportes.index')
            ->with('status', __('Transporte updated.'));
    }
}
