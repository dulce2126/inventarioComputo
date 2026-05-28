@extends('layouts.app')

@section('title', 'Detalle de ubicación | Inventario Centro de Cómputo')
@section('eyebrow', 'Módulo de ubicaciones')
@section('page-title', $ubicacion->nombre_area)
@section('page-description', 'Consulta el detalle del área y los equipos asignados.')
@section('page-icon')
    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7.5-6.377 7.5-12A7.5 7.5 0 0 0 4.5 9c0 5.623 7.5 12 7.5 12Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" />
    </svg>
@endsection

@section('page-action')
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('ubicaciones.edit', $ubicacion) }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#90a0e9] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5 hover:bg-[#7f8fda]">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L9.38 17.273a4.5 4.5 0 0 1-1.897 1.13L3 19.5l1.097-4.483a4.5 4.5 0 0 1 1.13-1.897l11.635-11.633Z" />
            </svg>
            Editar
        </a>
        <a href="{{ route('ubicaciones.index') }}" class="inline-flex items-center gap-2 rounded-2xl border border-blue-100 bg-white/70 px-5 py-3 text-sm font-bold text-[#6575c8] shadow-sm transition hover:bg-[#f4f7ff]">
            Volver
        </a>
    </div>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-[0.9fr_1.6fr]">
        <section class="rounded-3xl border border-white/70 bg-white/55 p-6 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl">
            <h3 class="text-lg font-black text-blue-950">Información</h3>
            <dl class="mt-6 space-y-4 text-sm">
                <div class="rounded-2xl bg-[#f4f7ff]/70 p-4">
                    <dt class="font-bold text-blue-900/50">Área</dt>
                    <dd class="mt-1 font-black text-blue-950">{{ $ubicacion->nombre_area }}</dd>
                </div>
                <div class="rounded-2xl bg-white/65 p-4">
                    <dt class="font-bold text-blue-900/50">Capacidad</dt>
                    <dd class="mt-1 font-black text-blue-950">{{ $ubicacion->capacidad }}</dd>
                </div>
            </dl>
        </section>

        <section class="overflow-hidden rounded-3xl border border-white/70 bg-white/55 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl">
            <div class="border-b border-blue-100/80 px-6 py-5">
                <h3 class="text-lg font-black text-blue-950">Equipos asignados</h3>
            </div>
            @if ($ubicacion->equipos->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-blue-100/80 text-sm">
                        <thead class="bg-[#f4f7ff]/70 text-left text-xs font-black uppercase tracking-wide text-blue-900/55">
                            <tr>
                                <th class="px-6 py-4">Equipo</th>
                                <th class="px-6 py-4">Serie</th>
                                <th class="px-6 py-4">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-blue-100/70">
                            @foreach ($ubicacion->equipos as $equipo)
                                <tr class="transition hover:bg-[#f4f7ff]/55">
                                    <td class="px-6 py-5 font-black text-blue-950">{{ $equipo->tipo_equipo }} {{ $equipo->marca }}</td>
                                    <td class="px-6 py-5 font-semibold text-blue-900/65">{{ $equipo->num_serie }}</td>
                                    <td class="px-6 py-5">
                                        <span class="rounded-2xl bg-[#cedaf7]/70 px-3 py-1.5 text-xs font-bold text-[#6575c8]">{{ $equipo->estado }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-sm font-semibold text-blue-900/55">Esta ubicación aún no tiene equipos asignados.</div>
            @endif
        </section>
    </div>
@endsection



