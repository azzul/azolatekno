{{-- Ikon inline SVG untuk kartu tools (bukan Font Awesome — layout baru tidak memuat FA sama
     sekali, jadi <i class="fa-..."> akan selalu tampil kosong). Param: $icon (slug pendek). --}}
@php
    $strokeAttrs = 'fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"';
@endphp
@switch($icon ?? '')
    @case('search')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><circle cx="10.5" cy="10.5" r="6.5"/><line x1="20" y1="20" x2="15.3" y2="15.3"/></svg>
        @break

    @case('robot')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><rect x="4" y="8" width="16" height="11" rx="2.5"/><line x1="12" y1="8" x2="12" y2="4"/><circle cx="12" cy="3" r="1" fill="currentColor" stroke="none"/><circle cx="9" cy="13.5" r="1.2" fill="currentColor" stroke="none"/><circle cx="15" cy="13.5" r="1.2" fill="currentColor" stroke="none"/><line x1="8" y1="18" x2="16" y2="18"/></svg>
        @break

    @case('sitemap')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><rect x="9" y="3" width="6" height="5" rx="1"/><rect x="3" y="16" width="6" height="5" rx="1"/><rect x="15" y="16" width="6" height="5" rx="1"/><path d="M12 8v4M6 16v-2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2"/></svg>
        @break

    @case('bar-chart')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><line x1="5" y1="19" x2="5" y2="12"/><line x1="12" y1="19" x2="12" y2="6"/><line x1="19" y1="19" x2="19" y2="15"/></svg>
        @break

    @case('link')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M9.5 14.5l5-5"/><path d="M11 7l1.5-1.5a3.5 3.5 0 0 1 5 5L16 12"/><path d="M13 17l-1.5 1.5a3.5 3.5 0 0 1-5-5L8 12"/></svg>
        @break

    @case('code')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><polyline points="8.5 8 4.5 12 8.5 16"/><polyline points="15.5 8 19.5 12 15.5 16"/></svg>
        @break

    @case('hashtag')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><line x1="9" y1="4" x2="6.5" y2="20"/><line x1="17" y1="4" x2="14.5" y2="20"/><line x1="4" y1="9" x2="20" y2="9"/><line x1="3" y1="15" x2="19" y2="15"/></svg>
        @break

    @case('pen')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M5 19l1-4L16.5 4.5a1.8 1.8 0 0 1 2.5 2.5L8.5 17.5 4 19z"/><line x1="14" y1="7" x2="17" y2="10"/></svg>
        @break

    @case('qrcode')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><rect x="3.5" y="3.5" width="6" height="6" rx="1"/><rect x="14.5" y="3.5" width="6" height="6" rx="1"/><rect x="3.5" y="14.5" width="6" height="6" rx="1"/><line x1="14.5" y1="15" x2="14.5" y2="20.5"/><line x1="20.5" y1="15" x2="20.5" y2="15.01"/><line x1="17.5" y1="18" x2="20.5" y2="18"/><line x1="14.5" y1="20.5" x2="17.5" y2="20.5"/></svg>
        @break

    @case('lightbulb')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M9 18h6"/><path d="M10 21h4"/><path d="M12 3a6 6 0 0 0-3.5 10.9c.5.4.9 1 1 1.6l.1.5h4.8l.1-.5c.1-.6.5-1.2 1-1.6A6 6 0 0 0 12 3z"/></svg>
        @break

    @case('quote')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M7 8c-1.7 0-3 1.3-3 3v5h5v-5H6c0-1.1.9-2 2-2z"/><path d="M17 8c-1.7 0-3 1.3-3 3v5h5v-5h-3c0-1.1.9-2 2-2z"/></svg>
        @break

    @case('palette')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M12 3a9 9 0 1 0 0 18c1.1 0 2-.9 2-2 0-.5-.2-1-.5-1.3-.3-.4-.5-.8-.5-1.3 0-1.1.9-2 2-2H17a4 4 0 0 0 4-4c0-4.4-4-7.4-9-7.4z"/><circle cx="7.5" cy="10.5" r="1" fill="currentColor" stroke="none"/><circle cx="11" cy="7.5" r="1" fill="currentColor" stroke="none"/><circle cx="15.5" cy="8.5" r="1" fill="currentColor" stroke="none"/></svg>
        @break

    @case('tags')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M12.5 3.5H6a1.5 1.5 0 0 0-1.5 1.5v6.5l9 9 8-8-9-9z"/><circle cx="9" cy="9" r="1.3" fill="currentColor" stroke="none"/></svg>
        @break

    @case('trending-up')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><polyline points="4 16 10 10 14 14 20 6"/><polyline points="14 6 20 6 20 12"/></svg>
        @break

    @case('invoice')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M6 3h9l3 3v15H6z"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/></svg>
        @break

    @case('calculator')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><rect x="5" y="3" width="14" height="18" rx="2"/><line x1="8" y1="7" x2="16" y2="7"/><line x1="8" y1="12" x2="8" y2="12.01"/><line x1="12" y1="12" x2="12" y2="12.01"/><line x1="16" y1="12" x2="16" y2="12.01"/><line x1="8" y1="16" x2="8" y2="16.01"/><line x1="12" y1="16" x2="12" y2="16.01"/><line x1="16" y1="16" x2="16" y2="16.01"/></svg>
        @break

    @case('signature')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M6 3h9l3 3v15H6z"/><path d="M8.5 15.5c.8-1 1.5-1 2 0s1.2 1 2-.3c.6-1 1.2-.7 1.5 0"/></svg>
        @break

    @case('receipt')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M6 3h12v18l-2-1.3L14 21l-2-1.3L10 21l-2-1.3L6 21z"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="9" y1="12" x2="15" y2="12"/></svg>
        @break

    @case('gauge')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M4 15a8 8 0 1 1 16 0"/><line x1="12" y1="15" x2="16" y2="10"/><circle cx="12" cy="15" r="1.2" fill="currentColor" stroke="none"/></svg>
        @break

    @case('cpu')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9.5" y="9.5" width="5" height="5" rx="1"/><line x1="6" y1="10" x2="3" y2="10"/><line x1="6" y1="14" x2="3" y2="14"/><line x1="18" y1="10" x2="21" y2="10"/><line x1="18" y1="14" x2="21" y2="14"/><line x1="10" y1="6" x2="10" y2="3"/><line x1="14" y1="6" x2="14" y2="3"/><line x1="10" y1="18" x2="10" y2="21"/><line x1="14" y1="18" x2="14" y2="21"/></svg>
        @break

    @case('columns')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><rect x="4" y="4" width="16" height="16" rx="2"/><line x1="12" y1="4" x2="12" y2="20"/></svg>
        @break

    @case('check-badge')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M12 3l2.2 1.3 2.5-.3 1 2.3 2.3 1-.3 2.5L21 12l-1.3 2.2.3 2.5-2.3 1-1 2.3-2.5-.3L12 21l-2.2-1.3-2.5.3-1-2.3-2.3-1 .3-2.5L3 12l1.3-2.2-.3-2.5 2.3-1 1-2.3 2.5.3z"/><polyline points="9 12 11 14 15.5 9.5"/></svg>
        @break

    @case('network')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><circle cx="12" cy="5" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="12" cy="19" r="2"/><circle cx="19" cy="19" r="2"/><path d="M12 7v6M12 13L5 17M12 13l7 4"/></svg>
        @break

    @case('book-open')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M12 6c-1.5-1.3-3.5-2-6-2v13c2.5 0 4.5.7 6 2 1.5-1.3 3.5-2 6-2V4c-2.5 0-4.5.7-6 2z"/><line x1="12" y1="6" x2="12" y2="19"/></svg>
        @break

    @case('sparkles')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M11 4l1 3 3 1-3 1-1 3-1-3-3-1 3-1z"/><path d="M18 13l.7 2 2 .7-2 .7-.7 2-.7-2-2-.7 2-.7z"/><path d="M5 13l.6 1.7L7.3 15l-1.7.6L5 17.3l-.6-1.7L2.7 15l1.7-.6z"/></svg>
        @break

    @case('layers')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><polygon points="12 3 21 8 12 13 3 8"/><polyline points="3 13 12 18 21 13"/><polyline points="3 18 12 22.5 21 18"/></svg>
        @break

    @case('contrast')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><circle cx="12" cy="12" r="8.5"/><path d="M12 3.5a8.5 8.5 0 0 1 0 17z" fill="currentColor" stroke="none"/></svg>
        @break

    @case('cart')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><circle cx="9.5" cy="20" r="1.1" fill="currentColor" stroke="none"/><circle cx="17.5" cy="20" r="1.1" fill="currentColor" stroke="none"/><path d="M3 4h2l2.2 11h10.6L20 8H6.5"/></svg>
        @break

    @case('percent')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><line x1="19" y1="5" x2="5" y2="19"/><circle cx="7" cy="7" r="2.3"/><circle cx="17" cy="17" r="2.3"/></svg>
        @break

    @case('shield')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><polyline points="9 12 11 14 15.5 9.5"/></svg>
        @break

    @case('lock')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
        @break

    @case('globe')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><circle cx="12" cy="12" r="8.5"/><ellipse cx="12" cy="12" rx="3.7" ry="8.5"/><line x1="3.5" y1="12" x2="20.5" y2="12"/></svg>
        @break

    @case('currency')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><circle cx="8.5" cy="8.5" r="5"/><circle cx="15.5" cy="15.5" r="5"/></svg>
        @break

    @case('calendar')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><rect x="3.5" y="5" width="17" height="15.5" rx="2"/><line x1="3.5" y1="9.5" x2="20.5" y2="9.5"/><line x1="7.5" y1="3" x2="7.5" y2="7"/><line x1="16.5" y1="3" x2="16.5" y2="7"/></svg>
        @break

    @case('type')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><polyline points="5 6 5 4 19 4 19 6"/><line x1="12" y1="4" x2="12" y2="20"/><line x1="9" y1="20" x2="15" y2="20"/></svg>
        @break

    @case('map-pin')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.4"/></svg>
        @break

    @case('camera')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M4 8h3l1.5-2h7L17 8h3a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13.5" r="3.5"/></svg>
        @break

    @case('chat')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v9a1.5 1.5 0 0 1-1.5 1.5H10l-4.5 4v-4H5.5A1.5 1.5 0 0 1 4 14.5z"/><line x1="8" y1="9" x2="16" y2="9"/><line x1="8" y1="12.5" x2="13" y2="12.5"/></svg>
        @break

    @case('waveform')
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><line x1="4" y1="10" x2="4" y2="14"/><line x1="8" y1="6" x2="8" y2="18"/><line x1="12" y1="3" x2="12" y2="21"/><line x1="16" y1="7" x2="16" y2="17"/><line x1="20" y1="10" x2="20" y2="14"/></svg>
        @break

    @default
        <svg viewBox="0 0 24 24" class="{{ $class ?? 'h-5 w-5' }}" {!! $strokeAttrs !!}><circle cx="12" cy="12" r="8"/></svg>
@endswitch
