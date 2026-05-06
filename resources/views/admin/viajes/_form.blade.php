<div>
    <label for="user_id" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Cliente</label>
    <select
        id="user_id"
        name="user_id"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    >
        <option value="" disabled @selected(old('user_id') === null)>Selecciona un cliente</option>
        @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>
                {{ $user->name }} ({{ $user->email }})
            </option>
        @endforeach
    </select>
    @error('user_id')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="transporte_id" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Transporte</label>
    <select
        id="transporte_id"
        name="transporte_id"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    >
        <option value="" disabled @selected(old('transporte_id') === null)>Selecciona un transporte</option>
        @foreach ($transportes as $transporte)
            <option value="{{ $transporte->id }}" @selected((string) old('transporte_id') === (string) $transporte->id)>
                {{ str_replace('_', ' ', $transporte->tipo) }} - {{ $transporte->placa }}
            </option>
        @endforeach
    </select>
    @error('transporte_id')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="destino_id" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Destino</label>
    <select
        id="destino_id"
        name="destino_id"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    >
        <option value="" disabled @selected(old('destino_id') === null)>Selecciona un destino</option>
        @foreach ($destinos as $destino)
            <option value="{{ $destino->id }}" @selected((string) old('destino_id') === (string) $destino->id)>
                {{ $destino->nombre }} - {{ $destino->ciudad }}, {{ $destino->pais }}
            </option>
        @endforeach
    </select>
    @error('destino_id')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="hospedaje_id" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Hospedaje</label>
    <select
        id="hospedaje_id"
        name="hospedaje_id"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    >
        <option value="" disabled @selected(old('hospedaje_id') === null)>Selecciona un hospedaje</option>
        @foreach ($hospedajes as $hospedaje)
            <option value="{{ $hospedaje->id }}" @selected((string) old('hospedaje_id') === (string) $hospedaje->id)>
                {{ $hospedaje->nombre }} - {{ $hospedaje->tipo }}
            </option>
        @endforeach
    </select>
    @error('hospedaje_id')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="inicio" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Fecha de inicio</label>
    <input
        id="inicio"
        type="date"
        name="inicio"
        value="{{ old('inicio') }}"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    />
    @error('inicio')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="fin" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Fecha de fin</label>
    <input
        id="fin"
        type="date"
        name="fin"
        value="{{ old('fin') }}"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    />
    @error('fin')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="tipo" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Tipo de viaje</label>
    <select
        id="tipo"
        name="tipo"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    >
        <option value="{{ \App\Models\Viaje::TIPO_NORMAL }}" @selected(old('tipo', \App\Models\Viaje::TIPO_NORMAL) === \App\Models\Viaje::TIPO_NORMAL)>Normal</option>
        <option value="{{ \App\Models\Viaje::TIPO_REDONDO }}" @selected(old('tipo') === \App\Models\Viaje::TIPO_REDONDO)>Redondo</option>
    </select>
    @error('tipo')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="subtotal" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">Subtotal</label>
    <input
        id="subtotal"
        type="number"
        name="subtotal"
        min="0"
        step="0.01"
        value="{{ old('subtotal', '0.00') }}"
        required
        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
    />
    @error('subtotal')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<button
    type="submit"
    class="mt-2 inline-flex w-fit rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/25 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:ring-offset-slate-900"
>
    {{ $submitLabel }}
</button>
