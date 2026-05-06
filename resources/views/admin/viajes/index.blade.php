@extends('layouts.admin')

@section('title', 'Viajes')

@section('heading', 'Viajes')

@section('content')
    <div class="mb-4 flex justify-end">
        <a
            href="{{ route('admin.viajes.create') }}"
            class="inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:ring-offset-slate-950"
        >
            Nuevo viaje
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-blue-100/80 bg-white shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-blue-50/80 dark:bg-blue-950/30">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Cliente</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Destino</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Transporte</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Hospedaje</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Fechas</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($viajes as $viaje)
                    <tr class="transition hover:bg-blue-50/40 dark:hover:bg-blue-950/20">
                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900 dark:text-white">{{ $viaje->user->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600 dark:text-slate-400">{{ $viaje->destino->nombre }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600 dark:text-slate-400">{{ str_replace('_', ' ', $viaje->transporte->tipo) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600 dark:text-slate-400">{{ $viaje->hospedaje->nombre }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600 dark:text-slate-400">
                            {{ $viaje->inicio?->format('Y-m-d') }} - {{ $viaje->fin?->format('Y-m-d') }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm font-medium text-slate-800 dark:text-slate-200">${{ number_format((float) $viaje->subtotal, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-sm text-slate-500 dark:text-slate-400">
                            No hay viajes registrados todavia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $viajes->links() }}
    </div>
@endsection
