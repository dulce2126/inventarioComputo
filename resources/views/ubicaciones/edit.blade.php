@extends('layouts.app')

@section('title', 'Editar ubicación | Inventario Centro de Cómputo')
@section('eyebrow', 'Módulo de ubicaciones')
@section('page-title', 'Editar ubicación')
@section('page-description', 'Actualiza los datos del área sin alterar sus equipos relacionados.')
@section('page-icon')
    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7.5-6.377 7.5-12A7.5 7.5 0 0 0 4.5 9c0 5.623 7.5 12 7.5 12Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" />
    </svg>
@endsection

@section('page-action')
    <a href="{{ route('ubicaciones.index') }}" class="inline-flex items-center gap-2 rounded-2xl border border-blue-100 bg-white/70 px-5 py-3 text-sm font-bold text-[#6575c8] shadow-sm transition hover:bg-[#f4f7ff]">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Volver
    </a>
@endsection

@section('content')
    <section class="rounded-3xl border border-white/70 bg-white/55 p-6 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl">
        @include('ubicaciones.form', [
            'action' => route('ubicaciones.update', $ubicacion),
            'method' => 'PUT',
            'buttonText' => 'Actualizar ubicación',
        ])
    </section>
@endsection



