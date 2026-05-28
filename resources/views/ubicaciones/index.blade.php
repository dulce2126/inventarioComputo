@extends('layouts.app')

@section('title', 'Ubicaciones | Inventario Centro de Cómputo')
@section('eyebrow', 'Módulo de ubicaciones')
@section('page-title', 'Ubicaciones')
@section('page-description', 'Administra las áreas donde se asignan los equipos del centro de cómputo.')
@section('page-icon')
    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7.5-6.377 7.5-12A7.5 7.5 0 0 0 4.5 9c0 5.623 7.5 12 7.5 12Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" />
    </svg>
@endsection

@section('page-action')
    <a href="{{ route('ubicaciones.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#90a0e9] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5 hover:bg-[#7f8fda]">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Nueva ubicación
    </a>
@endsection

@section('content')
    <section class="overflow-hidden rounded-3xl border border-white/70 bg-white/55 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl">
        <div class="flex flex-col gap-5 border-b border-blue-100/80 px-6 py-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#cedaf7]/80 text-[#6f80d7] shadow-inner shadow-white">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                </span>
                <div>
                    <h3 class="text-xl font-black text-blue-950">Áreas registradas</h3>
                    <p class="mt-1 text-sm text-blue-900/60">Listado de todas las áreas disponibles en el sistema.</p>
                </div>
            </div>
            <form action="{{ route('ubicaciones.index') }}" method="GET" class="flex w-full items-center gap-3 rounded-2xl border border-[#cedaf7] bg-white/65 px-4 py-3 text-sm shadow-sm transition focus-within:border-[#b0c1f1] focus-within:ring-4 focus-within:ring-[#cedaf7]/40 lg:max-w-sm">
                <svg class="h-5 w-5 shrink-0 text-[#7f90df]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar ubicaciones..." class="min-w-0 flex-1 bg-transparent font-semibold text-blue-950 outline-none placeholder:text-[#90a0e9]">
                @if (request('q'))
                    <a href="{{ route('ubicaciones.index') }}" class="text-xs font-bold text-[#6575c8] hover:text-blue-950">Limpiar</a>
                @endif
            </form>
        </div>

        @if ($ubicaciones->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-blue-100/80 text-sm">
                    <thead class="bg-[#f4f7ff]/70 text-left text-xs font-black uppercase tracking-wide text-blue-900/55">
                        <tr>
                            <th class="px-6 py-4">Área</th>
                            <th class="px-6 py-4">Capacidad</th>
                            <th class="px-6 py-4">Equipos asignados</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-blue-100/70">
                        @foreach ($ubicaciones as $ubicacion)
                            <tr class="transition hover:bg-[#f4f7ff]/55">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#cedaf7]/80 text-[#6f80d7]">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15" />
                                            </svg>
                                        </span>
                                        <div>
                                            <p class="font-black text-blue-950">{{ $ubicacion->nombre_area }}</p>
                                            <p class="mt-1 text-xs font-medium text-blue-900/45">Área del centro de cómputo</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="inline-flex items-center gap-2 rounded-2xl bg-[#cedaf7]/70 px-4 py-2 font-bold text-[#6575c8]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" />
                                        </svg>
                                        {{ $ubicacion->capacidad }}
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="inline-flex items-center gap-2 rounded-2xl bg-white/70 px-4 py-2 font-bold text-[#6575c8] shadow-sm">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12M9.75 17.25v3m4.5-3v3M3.75 5.25A2.25 2.25 0 0 1 6 3h12a2.25 2.25 0 0 1 2.25 2.25v8.25A2.25 2.25 0 0 1 18 15.75H6a2.25 2.25 0 0 1-2.25-2.25V5.25Z" />
                                        </svg>
                                        {{ $ubicacion->equipos_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('ubicaciones.show', $ubicacion) }}" class="rounded-2xl border border-blue-100 bg-white/70 p-3 text-[#6f80d7] shadow-sm transition hover:-translate-y-0.5 hover:bg-[#f4f7ff]" title="Ver">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('ubicaciones.edit', $ubicacion) }}" class="rounded-2xl border border-blue-100 bg-white/70 p-3 text-[#6f80d7] shadow-sm transition hover:-translate-y-0.5 hover:bg-[#f4f7ff]" title="Editar">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L9.38 17.273a4.5 4.5 0 0 1-1.897 1.13L3 19.5l1.097-4.483a4.5 4.5 0 0 1 1.13-1.897l11.635-11.633Z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('ubicaciones.destroy', $ubicacion) }}" method="POST" onsubmit="return confirm('Deseas eliminar esta ubicación?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-2xl border border-blue-100 bg-white/70 p-3 text-blue-400 shadow-sm transition hover:-translate-y-0.5 hover:bg-[#f4f7ff] hover:text-[#6575c8]" title="Eliminar">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0 1 15.916 21H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .563c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916" />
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
                {{ $ubicaciones->links() }}
            </div>
        @else
            <div class="p-6">
                @include('partials.empty-state', [
                    'title' => request('q') ? 'No hay resultados' : 'No hay ubicaciones registradas',
                    'message' => request('q') ? 'No se encontraron ubicaciones que coincidan con la búsqueda.' : 'Crea la primera área para comenzar a organizar los equipos.',
                ])
            </div>
        @endif
    </section>
@endsection



