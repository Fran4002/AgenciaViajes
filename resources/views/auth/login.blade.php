@extends('layouts.guest')

@section('title', 'Log in')

@section('content')
    <div class="w-full max-w-md rounded-2xl border border-blue-100/80 bg-white p-8 shadow-lg shadow-blue-950/10 dark:border-blue-950/40 dark:bg-slate-900">
        <div class="mb-6">
            <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">Account</p>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-white">Log in</h1>
        </div>

        <form method="post" action="{{ route('login.store') }}" class="flex flex-col gap-4">
            @csrf

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-slate-600 dark:text-slate-400">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                />
                @error('email')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-slate-600 dark:text-slate-400">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                />
                @error('password')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                    class="size-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500/30 dark:border-slate-600 dark:bg-slate-950"
                />
                Remember me
            </label>

            <button
                type="submit"
                class="mt-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:ring-offset-slate-900"
            >
                Log in
            </button>
        </form>
    </div>
@endsection
