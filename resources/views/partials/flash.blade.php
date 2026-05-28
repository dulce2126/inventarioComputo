@if (session('success'))
    <div class="mb-6 flex items-start gap-3 rounded-3xl border border-blue-200/70 bg-[#f4f7ff]/80 px-5 py-4 text-sm font-semibold text-blue-800 shadow-sm backdrop-blur">
        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 flex items-start gap-3 rounded-3xl border border-slate-200/80 bg-white/75 px-5 py-4 text-sm font-semibold text-slate-700 shadow-sm backdrop-blur">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#7f90df]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 flex items-start gap-3 rounded-3xl border border-blue-200/80 bg-white/75 px-5 py-4 text-sm text-blue-900 shadow-sm backdrop-blur">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#6f80d7]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008ZM10.29 3.86 1.82 18a1.5 1.5 0 0 0 1.29 2.25h17.78A1.5 1.5 0 0 0 22.18 18L13.71 3.86a1.5 1.5 0 0 0-2.42 0Z" />
        </svg>
        <p class="font-bold">Revisa los campos marcados antes de continuar.</p>
    </div>
@endif



