@extends('layouts.admin')

@section('title', 'Editar hospedaje')

@section('heading', 'Editar hospedaje')

@section('content')
    <div class="max-w-lg rounded-2xl border border-blue-100/80 bg-white p-6 shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <form method="post" action="{{ route('admin.hospedajes.update', $hospedaje) }}" class="flex flex-col gap-4">
            @csrf
            @method('PUT')
            @include('admin.hospedajes._form', ['hospedaje' => $hospedaje, 'submitLabel' => 'Guardar cambios'])
        </form>
    </div>
@endsection
