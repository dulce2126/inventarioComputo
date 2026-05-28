<form action="{{ $action }}" method="POST" class="space-y-7">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label for="tipo_equipo" class="block text-sm font-black text-blue-950">Tipo de equipo</label>
            <input type="text" id="tipo_equipo" name="tipo_equipo" value="{{ old('tipo_equipo', $equipo->tipo_equipo ?? '') }}" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition placeholder:text-blue-900/35 focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50" placeholder="Computadora, laptop, proyector">
            @error('tipo_equipo')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="num_serie" class="block text-sm font-black text-blue-950">Número de serie</label>
            <input type="text" id="num_serie" name="num_serie" value="{{ old('num_serie', $equipo->num_serie ?? '') }}" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition placeholder:text-blue-900/35 focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50" placeholder="SN-001">
            @error('num_serie')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="marca" class="block text-sm font-black text-blue-950">Marca</label>
            <input type="text" id="marca" name="marca" value="{{ old('marca', $equipo->marca ?? '') }}" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition placeholder:text-blue-900/35 focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50" placeholder="Dell">
            @error('marca')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="modelo" class="block text-sm font-black text-blue-950">Modelo</label>
            <input type="text" id="modelo" name="modelo" value="{{ old('modelo', $equipo->modelo ?? '') }}" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition placeholder:text-blue-900/35 focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50" placeholder="OptiPlex 7010">
            @error('modelo')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="estado" class="block text-sm font-black text-blue-950">Estado</label>
            <select id="estado" name="estado" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50">
                @foreach (['Activo', 'En mantenimiento', 'Baja', 'Prestado'] as $estado)
                    <option value="{{ $estado }}" @selected(old('estado', $equipo->estado ?? '') === $estado)>{{ $estado }}</option>
                @endforeach
            </select>
            @error('estado')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="ubicacion_id" class="block text-sm font-black text-blue-950">Ubicación</label>
            <select id="ubicacion_id" name="ubicacion_id" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50">
                <option value="">Selecciona una ubicación</option>
                @foreach ($ubicaciones as $ubicacion)
                    <option value="{{ $ubicacion->id_ubicacion }}" @selected((string) old('ubicacion_id', $equipo->ubicacion_id ?? '') === (string) $ubicacion->id_ubicacion)>
                        {{ $ubicacion->nombre_area }}
                    </option>
                @endforeach
            </select>
            @error('ubicacion_id')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="caracteristicas" class="block text-sm font-black text-blue-950">Características</label>
            <textarea id="caracteristicas" name="caracteristicas" rows="4" class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition placeholder:text-blue-900/35 focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50" placeholder="Procesador, memoria, almacenamiento, observaciones">{{ old('caracteristicas', $equipo->caracteristicas ?? '') }}</textarea>
            @error('caracteristicas')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-blue-100/80 pt-6 sm:flex-row sm:justify-end">
        <a href="{{ route('equipos.index') }}" class="inline-flex justify-center rounded-2xl border border-blue-100 bg-white/70 px-5 py-3 text-sm font-bold text-[#6575c8] transition hover:bg-[#f4f7ff]">
            Cancelar
        </a>
        <button type="submit" class="inline-flex justify-center rounded-2xl bg-[#90a0e9] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5 hover:bg-[#7f8fda]">
            {{ $buttonText }}
        </button>
    </div>
</form>



