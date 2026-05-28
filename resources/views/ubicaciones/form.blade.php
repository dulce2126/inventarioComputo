<form action="{{ $action }}" method="POST" class="space-y-7">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label for="nombre_area" class="block text-sm font-black text-blue-950">Nombre del área</label>
            <input
                type="text"
                id="nombre_area"
                name="nombre_area"
                value="{{ old('nombre_area', $ubicacion->nombre_area ?? '') }}"
                class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition placeholder:text-blue-900/35 focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50"
                placeholder="Laboratorio A"
            >
            @error('nombre_area')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="capacidad" class="block text-sm font-black text-blue-950">Capacidad</label>
            <input
                type="number"
                id="capacidad"
                name="capacidad"
                value="{{ old('capacidad', $ubicacion->capacidad ?? '') }}"
                min="1"
                class="mt-2 block w-full rounded-2xl border border-blue-100 bg-white/70 px-4 py-3 text-sm font-semibold text-blue-950 shadow-sm outline-none transition placeholder:text-blue-900/35 focus:border-[#b0c1f1] focus:ring-4 focus:ring-blue-200/50"
                placeholder="30"
            >
            @error('capacidad')
                <p class="mt-2 text-sm font-semibold text-[#6575c8]">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-blue-100/80 pt-6 sm:flex-row sm:justify-end">
        <a href="{{ route('ubicaciones.index') }}" class="inline-flex justify-center rounded-2xl border border-blue-100 bg-white/70 px-5 py-3 text-sm font-bold text-[#6575c8] transition hover:bg-[#f4f7ff]">
            Cancelar
        </a>
        <button type="submit" class="inline-flex justify-center rounded-2xl bg-[#90a0e9] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5 hover:bg-[#7f8fda]">
            {{ $buttonText }}
        </button>
    </div>
</form>



