@extends('layouts.admin')

@section('title', 'Editar destino')

@section('heading', 'Editar destino')

@section('content')
    <div class="max-w-lg rounded-2xl border border-blue-100/80 bg-white p-6 shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <form method="post" action="{{ route('admin.destinos.update', $destino) }}" class="flex flex-col gap-4">
            @csrf
            @method('PUT')
            @include('admin.destinos._form', ['destino' => $destino, 'submitLabel' => 'Guardar cambios'])
        </form>
    </div>
@endsection
