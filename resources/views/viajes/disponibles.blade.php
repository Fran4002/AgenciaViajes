@extends('layouts.app')

@section('title', 'Viajes disponibles')

@section('content')
    <div class="rounded-2xl border border-blue-100/80 bg-white p-8 shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">Catalogo</p>
        <h1 class="mb-3 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Viajes disponibles</h1>
        <p class="mb-6 max-w-xl text-slate-600 dark:text-slate-400">
            Elige un viaje para agregarlo a tu lista y descargar su PDF despues.
        </p>

        @if ($viajes->isEmpty())
            <p class="text-sm text-slate-600 dark:text-slate-400">No hay viajes disponibles por ahora.</p>
        @else
            <div class="overflow-hidden rounded-xl border border-blue-100/80 dark:border-blue-950/40">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                    <thead class="bg-blue-50/80 dark:bg-blue-950/30">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Destino</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Fechas</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Transporte</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Hospedaje</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Subtotal</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Accion</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($viajes as $viaje)
                            <tr class="transition hover:bg-blue-50/40 dark:hover:bg-blue-950/20">
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $viaje->destino->nombre }}</td>
                                <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-400">
                                    {{ $viaje->inicio?->format('Y-m-d') }} - {{ $viaje->fin?->format('Y-m-d') }}
                                </td>
                                <td class="px-4 py-3 text-sm capitalize text-slate-600 dark:text-slate-400">{{ str_replace('_', ' ', $viaje->transporte->tipo) }}</td>
                                <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-400">{{ $viaje->hospedaje->nombre }}</td>
                                <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-400">${{ number_format((float) $viaje->subtotal, 2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    @if (auth()->id() === $viaje->user_id)
                                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Ya es tuyo</span>
                                    @else
                                        <form method="post" action="{{ route('viajes.take', $viaje) }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="inline-flex rounded-lg bg-blue-600 px-3 py-1.5 text-sm font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-700"
                                            >
                                                Tomar viaje
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $viajes->links() }}
            </div>
        @endif
    </div>
@endsection
