@php
    $mobileWaHref = 'https://wa.me/6285129370703?text=' . rawurlencode('Halo admin Azolatekno, saya mau tanya jasa azolatekno.');
    $mobileNavItems = [
        ['label' => 'Beranda', 'href' => url('/'), 'active' => request()->is('/')],
        ['label' => 'Layanan', 'href' => url('/layanan'), 'active' => request()->is('layanan*')],
        ['label' => 'Klien', 'href' => url('/klien-kami'), 'active' => request()->is('klien-kami')],
    ];
@endphp

<nav class="fixed inset-x-0 bottom-0 z-50 flex border-t border-ink-100 bg-white/95 backdrop-blur-md sm:hidden" style="padding-bottom: env(safe-area-inset-bottom);">
    @foreach ($mobileNavItems as $item)
        <a href="{{ $item['href'] }}" class="flex flex-1 flex-col items-center gap-1 py-2.5 text-[11px] font-medium {{ $item['active'] ? 'text-brand-700' : 'text-ink-500' }}">
            @if ($item['label'] === 'Beranda')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M4 11.5L12 4l8 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 10v9a1 1 0 001 1h3v-5a1 1 0 011-1h2a1 1 0 011 1v5h3a1 1 0 001-1v-9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            @elseif ($item['label'] === 'Layanan')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><rect x="4" y="8" width="16" height="11" rx="1.5" stroke="currentColor" stroke-width="1.8"/><path d="M9 8V6a3 3 0 013-3v0a3 3 0 013 3v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            @else
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M2.5 19c.5-3.5 3-5.5 6.5-5.5s6 2 6.5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M16 8.5a2.5 2.5 0 100-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M17.5 13.3c2.4.6 4 2.4 4.4 5.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            @endif
            {{ $item['label'] }}
        </a>
    @endforeach

    <a href="{{ $mobileWaHref }}" target="_blank" rel="noopener" class="flex flex-1 flex-col items-center gap-1 py-2.5 text-[11px] font-medium text-[#1fa855]">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.3-1.39a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2Zm5.8 14.14c-.24.68-1.4 1.3-1.93 1.35-.5.05-1.02.24-3.44-.72-2.9-1.16-4.76-4.1-4.9-4.3-.14-.2-1.17-1.56-1.17-2.97 0-1.4.74-2.09 1-2.38.26-.28.57-.35.76-.35h.55c.18 0 .42-.07.65.5.24.58.8 2 .87 2.14.07.14.12.31.02.5-.1.19-.15.31-.3.48-.15.17-.32.38-.45.5-.15.15-.31.31-.13.6.17.3.77 1.27 1.66 2.06 1.14 1.02 2.1 1.33 2.4 1.48.3.15.47.13.65-.08.18-.2.76-.88.96-1.19.2-.3.4-.25.66-.15.27.1 1.71.81 2 .96.3.15.5.22.57.35.07.13.07.75-.17 1.43Z"/></svg>
        WhatsApp
    </a>
</nav>
