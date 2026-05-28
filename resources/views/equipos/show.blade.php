@extends('layouts.app')

@section('title', 'Detalle de equipo | Inventario Centro de Cómputo')
@section('eyebrow', 'Módulo de equipos')
@section('page-title', $equipo->tipo_equipo . ' - ' . $equipo->num_serie)
@section('page-description', 'Consulta las características del equipo y su historial de mantenimientos.')
@section('page-icon')
    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12M9.75 17.25v3m4.5-3v3M3.75 5.25A2.25 2.25 0 0 1 6 3h12a2.25 2.25 0 0 1 2.25 2.25v8.25A2.25 2.25 0 0 1 18 15.75H6a2.25 2.25 0 0 1-2.25-2.25V5.25Z" />
    </svg>
@endsection

@section('page-action')
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('equipos.edit', $equipo) }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#90a0e9] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5 hover:bg-[#7f8fda]">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L9.38 17.273a4.5 4.5 0 0 1-1.897 1.13L3 19.5l1.097-4.483a4.5 4.5 0 0 1 1.13-1.897l11.635-11.633Z" />
            </svg>
            Editar
        </a>
        <a href="{{ route('equipos.index') }}" class="inline-flex items-center gap-2 rounded-2xl border border-blue-100 bg-white/70 px-5 py-3 text-sm font-bold text-[#6575c8] shadow-sm transition hover:bg-[#f4f7ff]">
            Volver
        </a>
    </div>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-[0.9fr_1.6fr]">
        <section class="rounded-3xl border border-white/70 bg-white/55 p-6 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl">
            <h3 class="text-lg font-black text-blue-950">Información del equipo</h3>
            <dl class="mt-6 space-y-4 text-sm">
                @foreach ([
                    'Tipo' => $equipo->tipo_equipo,
                    'Número de serie' => $equipo->num_serie,
                    'Marca / Modelo' => $equipo->marca . ' / ' . $equipo->modelo,
                    'Estado' => $equipo->estado,
                    'Ubicación' => $equipo->ubicacion?->nombre_area ?? 'Sin ubicación',
                ] as $label => $value)
                    <div class="rounded-2xl bg-[#f4f7ff]/70 p-4">
                        <dt class="font-bold text-blue-900/50">{{ $label }}</dt>
                        <dd class="mt-1 font-black text-blue-950">{{ $value }}</dd>
                    </div>
                @endforeach
                <div class="rounded-2xl bg-white/65 p-4">
                    <dt class="font-bold text-blue-900/50">Características</dt>
                    <dd class="mt-1 whitespace-pre-line font-semibold text-blue-900/70">{{ $equipo->caracteristicas ?: 'Sin características registradas.' }}</dd>
                </div>
            </dl>
        </section>

        <section class="overflow-hidden rounded-3xl border border-white/70 bg-white/55 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl">
            <div class="border-b border-blue-100/80 px-6 py-5">
                <h3 class="text-lg font-black text-blue-950">Historial de mantenimientos</h3>
            </div>
            @if ($equipo->mantenimientos->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-blue-100/80 text-sm">
                        <thead class="bg-[#f4f7ff]/70 text-left text-xs font-black uppercase tracking-wide text-blue-900/55">
                            <tr>
                                <th class="px-6 py-4">Fecha</th>
                                <th class="px-6 py-4">Tipo</th>
                                <th class="px-6 py-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-blue-100/70">
                            @foreach ($equipo->mantenimientos as $mantenimiento)
                                <tr class="transition hover:bg-[#f4f7ff]/55">
                                    <td class="px-6 py-5 font-semibold text-blue-900/65">{{ $mantenimiento->fecha_mantenimiento->format('d/m/Y') }}</td>
                                    <td class="px-6 py-5 font-black text-blue-950">{{ $mantenimiento->tipo_mantenimiento }}</td>
                                    <td class="px-6 py-5 font-semibold text-blue-900/65">{{ $mantenimiento->acciones_realizadas }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-sm font-semibold text-blue-900/55">Este equipo aún no tiene mantenimientos registrados.</div>
            @endif
        </section>
    </div>
@endsection



