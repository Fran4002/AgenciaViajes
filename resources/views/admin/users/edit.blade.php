@extends('layouts.admin')

@section('title', 'Edit user')

@section('heading', 'Edit user')

@section('content')
    <div class="max-w-lg rounded-2xl border border-blue-100/80 bg-white p-6 shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <form method="post" action="{{ route('admin.users.update', $user) }}" class="flex flex-col gap-4">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['user' => $user, 'submitLabel' => 'Save changes'])
        </form>
    </div>
@endsection
