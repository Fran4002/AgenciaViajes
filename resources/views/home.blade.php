@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="rounded-2xl border border-blue-100/80 bg-white p-8 shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <div class="mb-4 flex justify-end">
            <a
                href="{{ route('viajes.disponibles') }}"
                class="inline-flex rounded-lg border border-blue-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 dark:border-blue-800 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
            >
                Ver viajes disponibles
            </a>
        </div>
        <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">Mis Viajes</p>
        <h1 class="mb-3 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Resumen de viajes</h1>
        <p class="mb-6 max-w-xl text-slate-600 dark:text-slate-400">
            Descarga un PDF con toda la informacion de tu viaje, incluyendo destino, transporte y hospedaje.
        </p>

        @if ($viajes->isEmpty())
            <p class="text-sm text-slate-600 dark:text-slate-400">Todavia no tienes viajes registrados.</p>
        @else
            <div class="overflow-hidden rounded-xl border border-blue-100/80 dark:border-blue-950/40">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                    <thead class="bg-blue-50/80 dark:bg-blue-950/30">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Destino</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Fechas</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Transporte</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Hospedaje</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">PDF</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($viajes as $viaje)
                            <tr class="transition hover:bg-blue-50/40 dark:hover:bg-blue-950/20">
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $viaje->destino->nombre }}</td>
                                <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-400">
                                    {{ $viaje->inicio?->format('Y-m-d') }} - {{ $viaje->fin?->format('Y-m-d') }}
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-400">{{ $viaje->transporte->tipo }}</td>
                                <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-400">{{ $viaje->hospedaje->nombre }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a
                                        href="{{ route('viajes.pdf', $viaje) }}"
                                        class="inline-flex rounded-lg bg-blue-600 px-3 py-1.5 text-sm font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-700"
                                    >
                                        Descargar PDF
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
