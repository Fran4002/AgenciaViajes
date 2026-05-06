@extends('layouts.admin')

@section('title', 'Transportes')

@section('heading', 'Transportes')

@section('content')
    <div class="mb-4 flex justify-end">
        <a
            href="{{ route('admin.transportes.create') }}"
            class="inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:ring-offset-slate-950"
        >
            Nuevo transporte
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-blue-100/80 bg-white shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-blue-50/80 dark:bg-blue-950/30">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Tipo</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Placa</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Capacidad</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @foreach ($transportes as $transporte)
                    <tr class="transition hover:bg-blue-50/40 dark:hover:bg-blue-950/20">
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-800 capitalize dark:text-slate-200">{{ str_replace('_', ' ', $transporte->tipo) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900 dark:text-white">{{ $transporte->placa }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600 dark:text-slate-400">{{ $transporte->capacidad }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                            <a href="{{ route('admin.transportes.show', $transporte) }}" class="font-medium text-slate-600 underline-offset-2 hover:text-slate-800 hover:underline dark:text-slate-300 dark:hover:text-slate-100">Ver</a>
                            <a href="{{ route('admin.transportes.edit', $transporte) }}" class="ml-3 font-semibold text-blue-700 underline-offset-2 hover:text-blue-800 hover:underline dark:text-blue-400 dark:hover:text-blue-300">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $transportes->links() }}
    </div>
@endsection
