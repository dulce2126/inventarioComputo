@extends('layouts.app')

@section('title', 'Equipos | Inventario Centro de Cómputo')
@section('eyebrow', 'Módulo de equipos')
@section('page-title', 'Equipos')
@section('page-description', 'Consulta y administra los equipos asignados a cada área.')
@section('page-icon')
    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12M9.75 17.25v3m4.5-3v3M3.75 5.25A2.25 2.25 0 0 1 6 3h12a2.25 2.25 0 0 1 2.25 2.25v8.25A2.25 2.25 0 0 1 18 15.75H6a2.25 2.25 0 0 1-2.25-2.25V5.25Z" />
    </svg>
@endsection

@section('page-action')
    <a href="{{ route('equipos.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#90a0e9] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5 hover:bg-[#7f8fda]">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Nuevo equipo
    </a>
@endsection

@section('content')
    <section class="overflow-hidden rounded-3xl border border-white/70 bg-white/55 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl">
        <div class="flex flex-col gap-5 border-b border-blue-100/80 px-6 py-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#cedaf7]/80 text-[#6f80d7] shadow-inner shadow-white">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12M9.75 17.25v3m4.5-3v3M3.75 5.25A2.25 2.25 0 0 1 6 3h12a2.25 2.25 0 0 1 2.25 2.25v8.25A2.25 2.25 0 0 1 18 15.75H6a2.25 2.25 0 0 1-2.25-2.25V5.25Z" />
                    </svg>
                </span>
                <div>
                    <h3 class="text-xl font-black text-blue-950">Inventario registrado</h3>
                    <p class="mt-1 text-sm text-blue-900/60">Equipos disponibles, estado actual y ubicación asignada.</p>
                </div>
            </div>
            <form action="{{ route('equipos.index') }}" method="GET" class="flex w-full items-center gap-3 rounded-2xl border border-[#cedaf7] bg-white/65 px-4 py-3 text-sm shadow-sm transition focus-within:border-[#b0c1f1] focus-within:ring-4 focus-within:ring-[#cedaf7]/40 lg:max-w-sm">
                <svg class="h-5 w-5 shrink-0 text-[#7f90df]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar equipos..." class="min-w-0 flex-1 bg-transparent font-semibold text-blue-950 outline-none placeholder:text-[#90a0e9]">
                @if (request('q'))
                    <a href="{{ route('equipos.index') }}" class="text-xs font-bold text-[#6575c8] hover:text-blue-950">Limpiar</a>
                @endif
            </form>
        </div>

        @if ($equipos->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-blue-100/80 text-sm">
                    <thead class="bg-[#f4f7ff]/70 text-left text-xs font-black uppercase tracking-wide text-blue-900/55">
                        <tr>
                            <th class="px-6 py-4">Equipo</th>
                            <th class="px-6 py-4">Serie</th>
                            <th class="px-6 py-4">Marca / Modelo</th>
                            <th class="px-6 py-4">Estado</th>
                            <th class="px-6 py-4">Ubicación</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-blue-100/70">
                        @foreach ($equipos as $equipo)
                            <tr class="transition hover:bg-[#f4f7ff]/55">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#cedaf7]/80 text-[#6f80d7]">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12M9.75 17.25v3m4.5-3v3M3.75 5.25A2.25 2.25 0 0 1 6 3h12a2.25 2.25 0 0 1 2.25 2.25v8.25A2.25 2.25 0 0 1 18 15.75H6a2.25 2.25 0 0 1-2.25-2.25V5.25Z" />
                                            </svg>
                                        </span>
                                        <p class="font-black text-blue-950">{{ $equipo->tipo_equipo }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-5 font-semibold text-blue-900/65">{{ $equipo->num_serie }}</td>
                                <td class="px-6 py-5 font-semibold text-blue-900/65">{{ $equipo->marca }} / {{ $equipo->modelo }}</td>
                                <td class="px-6 py-5">
                                    <span class="rounded-2xl bg-[#cedaf7]/70 px-3 py-1.5 text-xs font-bold text-[#6575c8]">{{ $equipo->estado }}</span>
                                </td>
                                <td class="px-6 py-5 font-semibold text-blue-900/65">{{ $equipo->ubicacion?->nombre_area ?? 'Sin ubicación' }}</td>
                                <td class="px-6 py-5">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('equipos.show', $equipo) }}" class="rounded-2xl border border-blue-100 bg-white/70 p-3 text-[#6f80d7] shadow-sm transition hover:-translate-y-0.5 hover:bg-[#f4f7ff]" title="Ver">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('equipos.edit', $equipo) }}" class="rounded-2xl border border-blue-100 bg-white/70 p-3 text-[#6f80d7] shadow-sm transition hover:-translate-y-0.5 hover:bg-[#f4f7ff]" title="Editar">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L9.38 17.273a4.5 4.5 0 0 1-1.897 1.13L3 19.5l1.097-4.483a4.5 4.5 0 0 1 1.13-1.897l11.635-11.633Z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('equipos.destroy', $equipo) }}" method="POST" onsubmit="return confirm('Deseas eliminar este equipo?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-2xl border border-blue-100 bg-white/70 p-3 text-blue-400 shadow-sm transition hover:-translate-y-0.5 hover:bg-[#f4f7ff] hover:text-[#6575c8]" title="Eliminar">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0 1 15.916 21H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-blue-100/80 px-6 py-5">
                {{ $equipos->links() }}
            </div>
        @else
            <div class="p-6">
                @include('partials.empty-state', [
                    'title' => request('q') ? 'No hay resultados' : 'No hay equipos registrados',
                    'message' => request('q') ? 'No se encontraron equipos que coincidan con la búsqueda.' : 'Agrega el primer equipo del centro de cómputo para iniciar el inventario.',
                ])
            </div>
        @endif
    </section>
@endsection



