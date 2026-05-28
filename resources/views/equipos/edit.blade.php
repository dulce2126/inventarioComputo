@extends('layouts.app')

@section('title', 'Editar equipo | Inventario Centro de Cómputo')
@section('eyebrow', 'Módulo de equipos')
@section('page-title', 'Editar equipo')
@section('page-description', 'Actualiza los datos técnicos y la ubicación del equipo.')
@section('page-icon')
    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12M9.75 17.25v3m4.5-3v3M3.75 5.25A2.25 2.25 0 0 1 6 3h12a2.25 2.25 0 0 1 2.25 2.25v8.25A2.25 2.25 0 0 1 18 15.75H6a2.25 2.25 0 0 1-2.25-2.25V5.25Z" />
    </svg>
@endsection

@section('page-action')
    <a href="{{ route('equipos.index') }}" class="inline-flex items-center gap-2 rounded-2xl border border-blue-100 bg-white/70 px-5 py-3 text-sm font-bold text-[#6575c8] shadow-sm transition hover:bg-[#f4f7ff]">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Volver
    </a>
@endsection

@section('content')
    <section class="rounded-3xl border border-white/70 bg-white/55 p-6 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl">
        @include('equipos.form', [
            'action' => route('equipos.update', $equipo),
            'method' => 'PUT',
            'buttonText' => 'Actualizar equipo',
        ])
    </section>
@endsection



