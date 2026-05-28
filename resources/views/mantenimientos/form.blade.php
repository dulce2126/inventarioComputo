<form action="{{ $action }}" method="POST" class="space-y-7">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label for="id_equipo" class="block text-sm font-black text-blue-950">Equipo</label>
            <select id="id_equipo" name="id_equipo" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50">
                <option value="">Selecciona un equipo</option>
                @foreach ($equipos as $equipo)
                    <option value="{{ $equipo->id_equipo }}" @selected((string) old('id_equipo', $mantenimiento->id_equipo ?? '') === (string) $equipo->id_equipo)>
                        {{ $equipo->tipo_equipo }} - {{ $equipo->marca }} {{ $equipo->modelo }} - {{ $equipo->num_serie }}
                    </option>
                @endforeach
            </select>
            @error('id_equipo')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tipo_mantenimiento" class="block text-sm font-black text-blue-950">Tipo de mantenimiento</label>
            <select id="tipo_mantenimiento" name="tipo_mantenimiento" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50">
                @foreach (['Preventivo', 'Correctivo', 'Instalación', 'Revisión'] as $tipo)
                    <option value="{{ $tipo }}" @selected(old('tipo_mantenimiento', $mantenimiento->tipo_mantenimiento ?? '') === $tipo)>{{ $tipo }}</option>
                @endforeach
            </select>
            @error('tipo_mantenimiento')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="fecha_mantenimiento" class="block text-sm font-black text-blue-950">Fecha de mantenimiento</label>
            <input
                type="date"
                id="fecha_mantenimiento"
                name="fecha_mantenimiento"
                value="{{ old('fecha_mantenimiento', isset($mantenimiento) && $mantenimiento->fecha_mantenimiento ? $mantenimiento->fecha_mantenimiento->format('Y-m-d') : '') }}"
                class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50"
            >
            @error('fecha_mantenimiento')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="descripcion_falla" class="block text-sm font-black text-blue-950">Descripción de falla</label>
            <textarea id="descripcion_falla" name="descripcion_falla" rows="4" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition placeholder:text-blue-900/35 focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50" placeholder="Describe la falla reportada, si aplica">{{ old('descripcion_falla', $mantenimiento->descripcion_falla ?? '') }}</textarea>
            @error('descripcion_falla')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="acciones_realizadas" class="block text-sm font-black text-blue-950">Acciones realizadas</label>
            <textarea id="acciones_realizadas" name="acciones_realizadas" rows="5" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition placeholder:text-blue-900/35 focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50" placeholder="Describe las actividades realizadas durante el mantenimiento">{{ old('acciones_realizadas', $mantenimiento->acciones_realizadas ?? '') }}</textarea>
            @error('acciones_realizadas')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-blue-100/80 pt-6 sm:flex-row sm:justify-end">
        <a href="{{ route('mantenimientos.index') }}" class="inline-flex justify-center rounded-2xl border border-blue-100 bg-white/70 px-5 py-3 text-sm font-bold text-[#6575c8] transition hover:bg-[#f4f7ff]">
            Cancelar
        </a>
        <button type="submit" class="inline-flex justify-center rounded-2xl bg-[#90a0e9] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5 hover:bg-[#7f8fda]">
            {{ $buttonText }}
        </button>
    </div>
</form>



