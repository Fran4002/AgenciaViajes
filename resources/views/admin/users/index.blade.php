@extends('layouts.admin')

@section('title', 'Users')

@section('heading', 'Users')

@section('content')
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
        <form
            method="post"
            action="{{ route('admin.users.import') }}"
            enctype="multipart/form-data"
            class="flex flex-col gap-2 sm:flex-row sm:items-center"
        >
            @csrf
            <label class="text-sm text-slate-600 dark:text-slate-400">
                <span class="sr-only">Spreadsheet</span>
                <input
                    type="file"
                    name="file"
                    accept=".xlsx,.xls,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,text/csv"
                    required
                    class="block w-full max-w-xs text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-blue-900 hover:file:bg-blue-100 dark:text-slate-400 dark:file:bg-blue-950/50 dark:file:text-blue-100 dark:hover:file:bg-blue-950"
                />
            </label>
            <button
                type="submit"
                class="inline-flex shrink-0 rounded-lg border border-blue-200 bg-white px-4 py-2 text-sm font-medium text-slate-800 transition hover:border-blue-300 hover:bg-blue-50 dark:border-blue-800 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
            >
                Import users
            </button>
        </form>
        <a
            href="{{ route('admin.users.create') }}"
            class="inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:ring-offset-slate-950"
        >
            New user
        </a>
    </div>

    <p class="mb-4 text-sm text-slate-500 dark:text-slate-400">
        Import expects a header row with columns: <span class="font-medium text-slate-700 dark:text-slate-300">name</span>,
        <span class="font-medium text-slate-700 dark:text-slate-300">email</span>,
        <span class="font-medium text-slate-700 dark:text-slate-300">role</span> (<code class="rounded bg-blue-50 px-1 py-0.5 text-xs text-blue-900 dark:bg-blue-950/60 dark:text-blue-100">admin</code> or <code class="rounded bg-blue-50 px-1 py-0.5 text-xs text-blue-900 dark:bg-blue-950/60 dark:text-blue-100">user</code>),
        <span class="font-medium text-slate-700 dark:text-slate-300">password</span>.
    </p>

    <div class="overflow-hidden rounded-2xl border border-blue-100/80 bg-white shadow-sm shadow-blue-950/5 dark:border-blue-950/40 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-blue-50/80 dark:bg-blue-950/30">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Email</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Role</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-blue-900/80 dark:text-blue-200/90">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @foreach ($users as $user)
                    <tr class="transition hover:bg-blue-50/40 dark:hover:bg-blue-950/20">
                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900 dark:text-white">{{ $user->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600 dark:text-slate-400">{{ $user->email }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm capitalize text-slate-800 dark:text-slate-200">{{ $user->role }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                            <a href="{{ route('admin.users.edit', $user) }}" class="font-semibold text-blue-700 underline-offset-2 hover:text-blue-800 hover:underline dark:text-blue-400 dark:hover:text-blue-300">Edit</a>
                            <form method="post" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 font-medium text-red-600 hover:underline dark:text-red-400">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
@endsection
