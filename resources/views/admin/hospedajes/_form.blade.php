<div>
    <label for="nombre" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Nombre</label>
    <input
        id="nombre"
        type="text"
        name="nombre"
        value="{{ old('nombre', $hospedaje?->nombre) }}"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    />
    @error('nombre')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="direccion" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Direccion</label>
    <input
        id="direccion"
        type="text"
        name="direccion"
        value="{{ old('direccion', $hospedaje?->direccion) }}"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    />
    @error('direccion')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="capacidad" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Capacidad</label>
    <input
        id="capacidad"
        type="number"
        min="1"
        max="65535"
        name="capacidad"
        value="{{ old('capacidad', $hospedaje?->capacidad) }}"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    />
    @error('capacidad')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="tipo" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Tipo</label>
    <select
        id="tipo"
        name="tipo"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    >
        <option value="{{ \App\Models\Hospedaje::TIPO_HOTEL }}" @selected(old('tipo', $hospedaje?->tipo) === \App\Models\Hospedaje::TIPO_HOTEL)>Hotel</option>
        <option value="{{ \App\Models\Hospedaje::TIPO_HOSTAL }}" @selected(old('tipo', $hospedaje?->tipo) === \App\Models\Hospedaje::TIPO_HOSTAL)>Hostal</option>
        <option value="{{ \App\Models\Hospedaje::TIPO_CASA }}" @selected(old('tipo', $hospedaje?->tipo) === \App\Models\Hospedaje::TIPO_CASA)>Casa</option>
    </select>
    @error('tipo')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<button
    type="submit"
    class="mt-2 inline-flex w-fit rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:ring-offset-slate-900"
>
    {{ $submitLabel }}
</button>
