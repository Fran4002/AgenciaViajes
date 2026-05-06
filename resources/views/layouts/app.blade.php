<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.partials.head', ['title' => trim($__env->yieldContent('title')) ?: null])
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <header class="border-b border-blue-100/80 bg-white px-6 py-4 shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <div class="mx-auto flex max-w-4xl items-center justify-between">
            <div class="flex items-center gap-5">
                <span class="text-sm font-semibold text-blue-950 dark:text-blue-100">{{ config('app.name') }}</span>
                <a
                    href="{{ route('home') }}"
                    class="text-sm font-medium transition {{ request()->routeIs('home') ? 'text-blue-700 dark:text-blue-300' : 'text-slate-500 hover:text-blue-700 dark:text-slate-400 dark:hover:text-blue-300' }}"
                >
                    Mis viajes
                </a>
                <a
                    href="{{ route('viajes.disponibles') }}"
                    class="text-sm font-medium transition {{ request()->routeIs('viajes.disponibles') ? 'text-blue-700 dark:text-blue-300' : 'text-slate-500 hover:text-blue-700 dark:text-slate-400 dark:hover:text-blue-300' }}"
                >
                    Viajes disponibles
                </a>
            </div>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="text-sm font-medium text-slate-500 underline-offset-4 transition hover:text-blue-700 hover:underline dark:text-slate-400 dark:hover:text-blue-300"
                >
                    Log out
                </button>
            </form>
        </div>
    </header>
    <main class="mx-auto max-w-4xl p-6">
        @if (session('status'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200">
                {{ session('status') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
