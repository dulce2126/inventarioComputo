<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventario Centro de Cómputo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f7ff] font-sans text-blue-950 antialiased">
    <div class="fixed inset-0 -z-10 overflow-hidden bg-[radial-gradient(circle_at_top_left,_rgba(206,218,247,0.65),_transparent_36%),linear-gradient(135deg,_#f8fbff_0%,_#f4f7ff_48%,_#e7edfb_100%)]"></div>
    <div class="fixed left-1/2 top-0 -z-10 h-96 w-96 -translate-x-1/2 rounded-full bg-[#b0c1f1]/25 blur-3xl"></div>

    <div class="min-h-screen p-4 lg:grid lg:grid-cols-[280px_1fr] lg:gap-5 lg:p-5">
        <aside class="mb-5 rounded-3xl border border-white/70 bg-white/55 p-5 shadow-[0_24px_80px_rgba(37,99,235,0.12)] backdrop-blur-xl lg:sticky lg:top-5 lg:mb-0 lg:h-[calc(100vh-2.5rem)]">
            <a href="{{ route('ubicaciones.index') }}" class="flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#cedaf7] text-[#6f80d7] shadow-inner shadow-white">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25A2.25 2.25 0 0 1 5.25 3h13.5A2.25 2.25 0 0 1 21 5.25Z" />
                    </svg>
                </span>
                <span>
                    <span class="block text-sm font-extrabold uppercase tracking-wide text-[#6575c8]">Centro de Cómputo</span>
                    <span class="mt-1 block text-sm font-medium text-blue-900/60">Inventario de Equipos</span>
                </span>
            </a>

            <div class="mt-10">
                <p class="px-3 text-xs font-bold uppercase tracking-wider text-blue-900/45">Navegación</p>
                <nav class="mt-4 space-y-2">
                    <a href="{{ route('ubicaciones.index') }}" class="{{ request()->routeIs('ubicaciones.*') ? 'border-[#b0c1f1] bg-[#90a0e9] text-white shadow-lg shadow-blue-500/20' : 'border-transparent text-blue-900/70 hover:border-blue-200 hover:bg-white/70 hover:text-[#6575c8]' }} group flex items-center gap-3 rounded-2xl border px-4 py-3 text-sm font-bold transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7.5-6.377 7.5-12A7.5 7.5 0 0 0 4.5 9c0 5.623 7.5 12 7.5 12Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" />
                        </svg>
                        Ubicaciones
                    </a>
                    <a href="{{ route('equipos.index') }}" class="{{ request()->routeIs('equipos.*') ? 'border-[#b0c1f1] bg-[#90a0e9] text-white shadow-lg shadow-blue-500/20' : 'border-transparent text-blue-900/70 hover:border-blue-200 hover:bg-white/70 hover:text-[#6575c8]' }} group flex items-center gap-3 rounded-2xl border px-4 py-3 text-sm font-bold transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12M9.75 17.25v3m4.5-3v3M3.75 5.25A2.25 2.25 0 0 1 6 3h12a2.25 2.25 0 0 1 2.25 2.25v8.25A2.25 2.25 0 0 1 18 15.75H6a2.25 2.25 0 0 1-2.25-2.25V5.25Z" />
                        </svg>
                        Equipos
                    </a>
                    <a href="{{ route('mantenimientos.index') }}" class="{{ request()->routeIs('mantenimientos.*') ? 'border-[#b0c1f1] bg-[#90a0e9] text-white shadow-lg shadow-blue-500/20' : 'border-transparent text-blue-900/70 hover:border-blue-200 hover:bg-white/70 hover:text-[#6575c8]' }} group flex items-center gap-3 rounded-2xl border px-4 py-3 text-sm font-bold transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.83-5.83M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17 6.344 20.246a2.25 2.25 0 0 1-3.182-3.182l5.076-5.076m7.932-.568 3.182-3.182a2.25 2.25 0 0 0-3.182-3.182l-.53.53-2.122-2.121-2.121 2.121 2.121 2.122-.53.53a2.25 2.25 0 0 0-.568 2.182Z" />
                        </svg>
                        Mantenimientos
                    </a>
                </nav>
            </div>

            <div class="mt-10">
                <p class="px-3 text-xs font-bold uppercase tracking-wider text-blue-900/45">Sistema</p>
                <div class="mt-4 space-y-2 text-sm font-semibold text-blue-900/60">
                    <div class="flex items-center gap-3 rounded-2xl px-4 py-3">
                        <svg class="h-5 w-5 text-[#7f90df]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.592 0L21.75 12M4.5 9.75v9.375c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v4.875h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                        </svg>
                        Inicio
                    </div>
                </div>
            </div>

            <div class="mt-10 rounded-3xl border border-white/70 bg-white/65 p-5 text-sm shadow-sm backdrop-blur">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#cedaf7] text-[#6f80d7]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M4.5 6.75h15A1.5 1.5 0 0 1 21 8.25v10.5a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18.75V8.25a1.5 1.5 0 0 1 1.5-1.5Z" />
                        </svg>
                    </span>
                    <div>
                        <p class="font-extrabold text-[#6575c8]">Sistema en línea</p>
                        <p class="mt-1 text-blue-900/55">Inventario activo</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="min-w-0 rounded-3xl border border-white/70 bg-white/40 shadow-[0_24px_80px_rgba(37,99,235,0.10)] backdrop-blur-xl">
            <main class="px-5 py-7 sm:px-8">
                <section class="relative mb-7 overflow-hidden rounded-3xl border border-white/80 bg-white/50 p-6 shadow-[0_18px_60px_rgba(37,99,235,0.10)] backdrop-blur-xl sm:p-8">
                    <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_85%_10%,_rgba(176,193,241,0.35),_transparent_34%),linear-gradient(135deg,_rgba(255,255,255,0.80),_rgba(219,234,254,0.42))]"></div>
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-start gap-5">
                            <div class="hidden h-20 w-20 shrink-0 items-center justify-center rounded-3xl border border-white/80 bg-white/65 text-[#6f80d7] shadow-xl shadow-blue-200/40 sm:flex">
                                @yield('page-icon')
                            </div>
                            <div>
                                <p class="text-sm font-extrabold text-[#6f80d7]">@yield('eyebrow', 'Administración')</p>
                                <h2 class="mt-2 text-3xl font-black tracking-tight text-blue-950">@yield('page-title')</h2>
                                <p class="mt-3 max-w-2xl text-sm leading-6 text-blue-900/65">@yield('page-description', 'Gestiona la información del sistema con una interfaz limpia y directa.')</p>
                            </div>
                        </div>
                        <div class="shrink-0">
                            @yield('page-action')
                        </div>
                    </div>
                </section>

                @include('partials.flash')

                @yield('content')

                <footer class="mt-7 rounded-3xl border border-white/70 bg-white/45 px-6 py-5 text-sm text-blue-900/55 backdrop-blur">
                    <span>&copy; 2026 Centro de Cómputo. Todos los derechos reservados.</span>
                </footer>
            </main>
        </div>
    </div>
</body>
</html>



