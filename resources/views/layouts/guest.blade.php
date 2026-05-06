<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.partials.head', ['title' => trim($__env->yieldContent('title')) ?: null])
<body class="min-h-screen bg-gradient-to-b from-blue-50 via-white to-slate-50 font-sans text-slate-900 antialiased dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 dark:text-slate-100">
    <div class="flex min-h-screen flex-col items-center justify-center p-6">
        @yield('content')
    </div>
</body>
</html>
