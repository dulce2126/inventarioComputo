@extends('layouts.app')

@section('title', 'Editar mantenimiento | Inventario Centro de Cómputo')
@section('eyebrow', 'Módulo de mantenimientos')
@section('page-title', 'Editar mantenimiento')
@section('page-description', 'Actualiza la información técnica del mantenimiento seleccionado.')
@section('page-icon')
    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.83-5.83M11.42 15.17 6.344 20.246a2.25 2.25 0 0 1-3.182-3.182l5.076-5.076" />
    </svg>
@endsection

@section('page-action')
    <a href="{{ route('mantenimientos.index') }}" class="inline-flex items-center gap-2 rounded-2xl border border-blue-100 bg-white/70 px-5 py-3 text-sm font-bold text-[#6575c8] shadow-sm transition hover:bg-[#f4f7ff]">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Volver
    </a>
@endsection

@section('content')
    <section class="rounded-3xl border border-white/70 bg-white/55 p-6 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl">
        @include('mantenimientos.form', [
            'action' => route('mantenimientos.update', $mantenimiento),
            'method' => 'PUT',
            'buttonText' => 'Actualizar mantenimiento',
        ])
    </section>
@endsection



