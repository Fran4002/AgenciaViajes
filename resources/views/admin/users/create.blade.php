@extends('layouts.admin')

@section('title', 'New user')

@section('heading', 'New user')

@section('content')
    <div class="max-w-lg rounded-2xl border border-blue-100/80 bg-white p-6 shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <form method="post" action="{{ route('admin.users.store') }}" class="flex flex-col gap-4">
            @csrf
            @include('admin.users._form', ['user' => null, 'submitLabel' => 'Create user'])
        </form>
    </div>
@endsection
