@extends('layouts.admin')

@section('title', 'Nuevo viaje')

@section('heading', 'Nuevo viaje')

@section('content')
    <div class="max-w-2xl rounded-2xl border border-blue-100/80 bg-white p-6 shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <form method="post" action="{{ route('admin.viajes.store') }}" class="flex flex-col gap-4">
            @csrf
            @include('admin.viajes._form', ['submitLabel' => 'Crear viaje'])
        </form>
    </div>
@endsection
