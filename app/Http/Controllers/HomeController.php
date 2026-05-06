<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $viajes = $user?->viajes()
            ->with(['destino', 'transporte', 'hospedaje'])
            ->orderByDesc('inicio')
            ->get() ?? new Collection;

        return view('home', compact('viajes'));
    }
}
