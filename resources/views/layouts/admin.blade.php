<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.partials.head', ['title' => trim($__env->yieldContent('title')) ?: null])
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="flex min-h-screen">
        <aside class="flex w-56 shrink-0 flex-col border-r border-blue-100/80 bg-white dark:border-blue-950/40 dark:bg-slate-900">
            <div class="border-b border-blue-100/80 px-4 py-4 dark:border-blue-950/40">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">Admin</p>
                <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ config('app.name') }}</p>
            </div>
            <nav class="flex flex-1 flex-col gap-1 p-3">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-900 dark:bg-blue-950/50 dark:text-blue-100' : 'text-slate-600 hover:bg-blue-50/60 dark:text-slate-400 dark:hover:bg-blue-950/30' }}"
                >
                    Dashboard
                </a>
                <a
                    href="{{ route('admin.users.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-900 dark:bg-blue-950/50 dark:text-blue-100' : 'text-slate-600 hover:bg-blue-50/60 dark:text-slate-400 dark:hover:bg-blue-950/30' }}"
                >
                    Users
                </a>
                <a
                    href="{{ route('admin.destinos.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.destinos.*') ? 'bg-blue-50 text-blue-900 dark:bg-blue-950/50 dark:text-blue-100' : 'text-slate-600 hover:bg-blue-50/60 dark:text-slate-400 dark:hover:bg-blue-950/30' }}"
                >
                    Destinos
                </a>
                <a
                    href="{{ route('admin.transportes.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.transportes.*') ? 'bg-blue-50 text-blue-900 dark:bg-blue-950/50 dark:text-blue-100' : 'text-slate-600 hover:bg-blue-50/60 dark:text-slate-400 dark:hover:bg-blue-950/30' }}"
                >
                    Transportes
                </a>
                <a
                    href="{{ route('admin.hospedajes.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.hospedajes.*') ? 'bg-blue-50 text-blue-900 dark:bg-blue-950/50 dark:text-blue-100' : 'text-slate-600 hover:bg-blue-50/60 dark:text-slate-400 dark:hover:bg-blue-950/30' }}"
                >
                    Hospedajes
                </a>
                <a
                    href="{{ route('admin.viajes.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.viajes.*') ? 'bg-blue-50 text-blue-900 dark:bg-blue-950/50 dark:text-blue-100' : 'text-slate-600 hover:bg-blue-50/60 dark:text-slate-400 dark:hover:bg-blue-950/30' }}"
                >
                    Viajes
                </a>
            </nav>
        </aside>
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between border-b border-blue-100/80 bg-white px-6 py-4 dark:border-blue-950/40 dark:bg-slate-900">
                <h1 class="text-lg font-semibold text-slate-900 dark:text-white">@yield('heading')</h1>
                <div class="flex items-center gap-4">
                    <span class="hidden text-sm text-slate-500 sm:inline dark:text-slate-400">{{ auth()->user()->name }}</span>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-lg border border-blue-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 dark:border-blue-800 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                        >
                            Log out
                        </button>
                    </form>
                </div>
            </header>
            <main class="flex-1 overflow-auto p-6">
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
        </div>
    </div>
</body>
</html>
