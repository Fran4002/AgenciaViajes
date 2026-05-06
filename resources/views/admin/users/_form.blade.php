<div>
    <label for="name" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Name</label>
    <input
        id="name"
        type="text"
        name="name"
        value="{{ old('name', $user?->name) }}"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    />
    @error('name')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="email" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
    <input
        id="email"
        type="email"
        name="email"
        value="{{ old('email', $user?->email) }}"
        required
        autocomplete="username"
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    />
    @error('email')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="password" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">
        Password @if ($user)<span class="font-normal text-slate-500">(leave blank to keep current)</span>@endif
    </label>
    <input
        id="password"
        type="password"
        name="password"
        @if (! $user) required @endif
        autocomplete="new-password"
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    />
    @error('password')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Confirm password</label>
    <input
        id="password_confirmation"
        type="password"
        name="password_confirmation"
        @if (! $user) required @endif
        autocomplete="new-password"
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    />
</div>

<div>
    <label for="role" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Role</label>
    <select
        id="role"
        name="role"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    >
        <option value="{{ \App\Models\User::ROLE_USER }}" @selected(old('role', $user?->role) === \App\Models\User::ROLE_USER)>User</option>
        <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(old('role', $user?->role) === \App\Models\User::ROLE_ADMIN)>Admin</option>
    </select>
    @error('role')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<button
    type="submit"
    class="mt-2 inline-flex w-fit rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:ring-offset-slate-900"
>
    {{ $submitLabel }}
</button>
