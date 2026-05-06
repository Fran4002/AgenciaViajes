<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.partials.head', ['title' => null])
<body class="min-h-screen bg-gradient-to-b from-blue-50 via-white to-slate-50 font-sans text-slate-900 antialiased dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 dark:text-slate-100">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-blue-100/80 bg-white/80 px-6 py-4 backdrop-blur dark:border-blue-950/50 dark:bg-slate-900/80">
            <div class="mx-auto flex max-w-5xl items-center justify-between">
                <span class="text-sm font-semibold tracking-tight text-blue-950 dark:text-blue-100">{{ config('app.name') }}</span>
                <nav class="flex items-center gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a
                                href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('home') }}"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm shadow-blue-600/25 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:ring-offset-slate-900"
                            >
                                {{ auth()->user()->isAdmin() ? 'Dashboard' : 'Home' }}
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="rounded-lg border border-blue-200 bg-white px-4 py-2 text-sm font-medium text-blue-800 shadow-sm transition hover:border-blue-300 hover:bg-blue-50 dark:border-blue-800 dark:bg-slate-900 dark:text-blue-100 dark:hover:bg-blue-950/40"
                            >
                                Log in
                            </a>
                        @endauth
                    @endif
                </nav>
            </div>
        </header>

        <main class="flex flex-1 flex-col items-center justify-center px-6 py-16">
            <div class="mx-auto max-w-2xl text-center">
                <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-blue-600 dark:text-blue-400">Welcome</p>
                <h1 class="mb-4 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Plan your next trip with clarity
                </h1>
                <p class="mx-auto mb-10 max-w-lg text-base leading-relaxed text-slate-600 dark:text-slate-400">
                    A calm, focused workspace for managing users and travel data. Sign in to continue.
                </p>
                @guest
                    @if (Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/30 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:ring-offset-slate-900"
                        >
                            Sign in
                        </a>
                    @endif
                @endguest
            </div>
        </main>

        <footer class="border-t border-blue-100/80 px-6 py-6 text-center text-xs text-slate-500 dark:border-blue-950/50 dark:text-slate-500">
            Laravel {{ app()->version() }}
        </footer>
    </div>
</body>
</html>
