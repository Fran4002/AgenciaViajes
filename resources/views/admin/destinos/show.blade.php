@extends('layouts.admin')

@section('title', 'Detalle destino')

@section('heading', 'Detalle destino')

@section('content')
    <div class="max-w-2xl rounded-2xl border border-blue-100/80 bg-white p-6 shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <dl class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Nombre</dt>
                <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100">{{ $destino->nombre }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Ciudad</dt>
                <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100">{{ $destino->ciudad }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Pais</dt>
                <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100">{{ $destino->pais }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Direccion</dt>
                <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100">{{ $destino->direccion }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex items-center gap-3">
            <a
                href="{{ route('admin.destinos.edit', $destino) }}"
                class="inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-700"
            >
                Editar destino
            </a>
            <a
                href="{{ route('admin.destinos.index') }}"
                class="inline-flex rounded-lg border border-blue-200 bg-white px-4 py-2 text-sm font-medium text-slate-800 transition hover:border-blue-300 hover:bg-blue-50 dark:border-blue-800 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
            >
                Volver
            </a>
        </div>
    </div>
@endsection
