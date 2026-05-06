@extends('layouts.admin')

@section('title', 'Nuevo hospedaje')

@section('heading', 'Nuevo hospedaje')

@section('content')
    <div class="max-w-lg rounded-2xl border border-blue-100/80 bg-white p-6 shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <form method="post" action="{{ route('admin.hospedajes.store') }}" class="flex flex-col gap-4">
            @csrf
            @include('admin.hospedajes._form', ['hospedaje' => null, 'submitLabel' => 'Crear hospedaje'])
        </form>
    </div>
@endsection
