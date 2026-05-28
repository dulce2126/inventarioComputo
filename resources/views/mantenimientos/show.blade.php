@extends('layouts.app')

@section('title', 'Detalle de mantenimiento | Inventario Centro de Cómputo')
@section('eyebrow', 'Módulo de mantenimientos')
@section('page-title', 'Mantenimiento del ' . $mantenimiento->fecha_mantenimiento->format('d/m/Y'))
@section('page-description', 'Detalle de acciones técnicas realizadas sobre el equipo.')
@section('page-icon')
    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.83-5.83M11.42 15.17 6.344 20.246a2.25 2.25 0 0 1-3.182-3.182l5.076-5.076" />
    </svg>
@endsection

@section('page-action')
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('mantenimientos.edit', $mantenimiento) }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#90a0e9] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5 hover:bg-[#7f8fda]">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L9.38 17.273a4.5 4.5 0 0 1-1.897 1.13L3 19.5l1.097-4.483a4.5 4.5 0 0 1 1.13-1.897l11.635-11.633Z" />
            </svg>
            Editar
        </a>
        <a href="{{ route('mantenimientos.index') }}" class="inline-flex items-center gap-2 rounded-2xl border border-blue-100 bg-white/70 px-5 py-3 text-sm font-bold text-[#6575c8] shadow-sm transition hover:bg-[#f4f7ff]">
            Volver
        </a>
    </div>
@endsection

@section('content')
    <section class="rounded-3xl border border-white/70 bg-white/55 p-6 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl">
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl bg-[#f4f7ff]/70 p-5">
                <p class="text-sm font-bold text-blue-900/50">Equipo</p>
                <p class="mt-1 font-black text-blue-950">{{ $mantenimiento->equipo?->tipo_equipo }} - {{ $mantenimiento->equipo?->num_serie }}</p>
            </div>
            <div class="rounded-2xl bg-[#f4f7ff]/70 p-5">
                <p class="text-sm font-bold text-blue-900/50">Ubicación</p>
                <p class="mt-1 font-black text-blue-950">{{ $mantenimiento->equipo?->ubicacion?->nombre_area ?? 'Sin ubicación' }}</p>
            </div>
            <div class="rounded-2xl bg-[#f4f7ff]/70 p-5">
                <p class="text-sm font-bold text-blue-900/50">Tipo</p>
                <p class="mt-1 font-black text-blue-950">{{ $mantenimiento->tipo_mantenimiento }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl border border-blue-100/80 bg-white/55 p-6">
                <h3 class="text-lg font-black text-blue-950">Descripción de falla</h3>
                <p class="mt-3 whitespace-pre-line text-sm font-semibold leading-6 text-blue-900/65">{{ $mantenimiento->descripcion_falla ?: 'Sin falla descrita.' }}</p>
            </div>
            <div class="rounded-3xl border border-blue-100/80 bg-white/55 p-6">
                <h3 class="text-lg font-black text-blue-950">Acciones realizadas</h3>
                <p class="mt-3 whitespace-pre-line text-sm font-semibold leading-6 text-blue-900/65">{{ $mantenimiento->acciones_realizadas }}</p>
            </div>
        </div>
    </section>
@endsection



