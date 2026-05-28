<div class="rounded-3xl border border-dashed border-blue-200/80 bg-white/45 px-6 py-14 text-center shadow-inner shadow-blue-100/40 backdrop-blur">
    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl bg-[#cedaf7]/80 text-[#6f80d7] shadow-sm">
        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5A3.375 3.375 0 0 0 10.125 2.25H8.25m0 12.75h7.5m-7.5 3h7.5m-9-15h3.375c.621 0 1.216.247 1.655.686l5.784 5.784c.439.439.686 1.034.686 1.655V18A2.25 2.25 0 0 1 16.5 20.25h-9A2.25 2.25 0 0 1 5.25 18V6A2.25 2.25 0 0 1 7.5 3.75Z" />
        </svg>
    </div>
    <h3 class="mt-5 text-lg font-black text-blue-950">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-blue-900/60">{{ $message }}</p>
    @isset($action)
        <div class="mt-6">
            {{ $action }}
        </div>
    @endisset
</div>



