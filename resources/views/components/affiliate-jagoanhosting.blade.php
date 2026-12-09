@props([
    'variant' => 'card', // 'card', 'compact', 'sidebar'
    'title' => 'Butuh Hosting atau VPS Murah & Kencang?',
    'description' => 'Rekomendasi server cloud hosting terbaik untuk website, aplikasi, dan project AI Anda. Dapatkan diskon ekstra 10% dengan kode kupon resmi Azolatekno.',
])

@php
    $affiliateUrl = 'https://member.jagoanhosting.com/aff.php?aff=8060';
    $bannerImg = 'https://www.jagoanhosting.com/blog/wp-content/uploads/2023/08/Hosting-Murah-Middle-Post-1.png';
    $promoCode = 'JHXAZOLATEKNO';
@endphp

@if ($variant === 'sidebar')
    {{-- Sidebar Variant (Compact Vertical) --}}
    <div class="mt-6 rounded-2xl border border-brand-200/80 bg-gradient-to-b from-brand-50/60 to-white p-5 shadow-soft">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-100 px-2.5 py-0.5 text-xs font-semibold text-brand-800">
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16h2a1 1 0 110 2H7a1 1 0 110-2h2V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.617a1 1 0 01.894-1.789l1.599.799L9 4.323V3a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                Partner Hosting
            </span>
            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-bold text-amber-800">Diskon 10%</span>
        </div>

        <a href="{{ $affiliateUrl }}" target="_blank" rel="sponsored nofollow noopener" class="group mt-3 block overflow-hidden rounded-xl border border-ink-100 shadow-sm transition hover:shadow-md">
            <img src="{{ $bannerImg }}" alt="Jagoan Hosting Promo Murah" loading="lazy" class="w-full object-cover transition duration-300 group-hover:scale-105">
        </a>

        <div class="mt-3.5">
            <p class="text-xs font-semibold text-ink-900">Kupon Diskon Ekstra 10%:</p>
            <div class="mt-1.5 flex items-center gap-1.5 rounded-lg border border-brand-200 bg-white p-1.5">
                <code class="flex-1 text-center font-mono text-xs font-bold tracking-wider text-brand-700">{{ $promoCode }}</code>
                <button type="button" onclick="navigator.clipboard.writeText('{{ $promoCode }}'); this.textContent='Tersalin!'; setTimeout(() => this.textContent='Salin', 2000)" class="rounded-md bg-brand-600 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-brand-700">
                    Salin
                </button>
            </div>
        </div>

        <a href="{{ $affiliateUrl }}" target="_blank" rel="sponsored nofollow noopener" class="mt-3 block w-full rounded-xl bg-ink-900 py-2 text-center text-xs font-semibold text-white transition hover:bg-brand-700">
            Beli Hosting Sekarang &rarr;
        </a>
    </div>

@elseif ($variant === 'compact')
    {{-- Compact Banner Row --}}
    <div class="reveal my-8 overflow-hidden rounded-2xl border border-brand-200 bg-gradient-to-r from-brand-50/80 via-white to-amber-50/50 p-5 shadow-soft">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="rounded-full bg-brand-600 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-white">Rekomendasi Hosting</span>
                    <span class="text-xs font-semibold text-amber-600">Diskon 10%</span>
                </div>
                <h4 class="text-base font-semibold text-ink-900">{{ $title }}</h4>
                <p class="text-xs text-ink-600">Gunakan kode promo <span class="font-mono font-bold text-brand-700">{{ $promoCode }}</span> saat checkout di Jagoan Hosting.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="navigator.clipboard.writeText('{{ $promoCode }}'); this.innerText='Kode Tersalin! ✓'; this.classList.add('bg-emerald-600','text-white'); setTimeout(() => { this.innerText='Salin Kode ({{ $promoCode }})'; this.classList.remove('bg-emerald-600','text-white'); }, 2500)" class="inline-flex items-center gap-1.5 rounded-xl border border-brand-300 bg-white px-3.5 py-2 text-xs font-semibold text-brand-800 shadow-sm transition hover:bg-brand-50">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path d="M8 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z"/><path d="M6 3a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2 3 3 0 01-3 3H9a3 3 0 01-3-3z"/></svg>
                    <span>Salin Kode ({{ $promoCode }})</span>
                </button>
                <a href="{{ $affiliateUrl }}" target="_blank" rel="sponsored nofollow noopener" class="btn-primary py-2 text-xs">
                    Klaim Diskon &rarr;
                </a>
            </div>
        </div>
    </div>

@else
    {{-- Full Featured Card Variant --}}
    <div class="reveal my-10 overflow-hidden rounded-3xl border border-brand-200/90 bg-gradient-to-br from-white via-brand-50/30 to-amber-50/40 p-6 shadow-soft sm:p-8">
        <div class="grid items-center gap-6 lg:grid-cols-12">
            {{-- Image Banner Column --}}
            <div class="lg:col-span-5">
                <a href="{{ $affiliateUrl }}" target="_blank" rel="sponsored nofollow noopener" class="group block overflow-hidden rounded-2xl border border-ink-100 bg-ink-900 shadow-sm transition duration-300 hover:shadow-lg">
                    <img src="{{ $bannerImg }}" alt="Promo Jagoan Hosting Murah - Azolatekno Partner" loading="lazy" class="w-full object-cover transition duration-500 group-hover:scale-105">
                </a>
            </div>

            {{-- Text & Voucher Column --}}
            <div class="flex flex-col justify-between space-y-4 lg:col-span-7">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 rounded-full bg-brand-100 px-3 py-1 text-xs font-semibold text-brand-800">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Official Hosting Partner
                        </span>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">
                            Hemat 10% Ekstra
                        </span>
                    </div>

                    <h3 class="mt-3 text-xl font-bold text-ink-900 sm:text-2xl">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $description }}</p>
                </div>

                {{-- Voucher Box --}}
                <div class="rounded-2xl border border-dashed border-brand-300 bg-white/90 p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <span class="text-xs font-medium uppercase tracking-wider text-ink-500">Kode Promo Eksklusif:</span>
                            <div class="mt-0.5 flex items-center gap-2">
                                <span class="font-mono text-lg font-extrabold tracking-wider text-brand-700 sm:text-xl">{{ $promoCode }}</span>
                                <span class="rounded bg-emerald-100 px-2 py-0.5 text-[11px] font-bold text-emerald-700">Potongan 10%</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <button type="button" onclick="navigator.clipboard.writeText('{{ $promoCode }}'); const btn=this; const orig=btn.innerHTML; btn.innerHTML='<svg class=\'h-4 w-4 text-emerald-600\' viewBox=\'0 0 20 20\' fill=\'currentColor\'><path fill-rule=\'evenodd\' d=\'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z\' clip-rule=\'evenodd\'/></svg> Tersalin!'; setTimeout(() => btn.innerHTML=orig, 2500)" class="inline-flex items-center gap-1.5 rounded-xl border border-ink-200 bg-ink-50 px-4 py-2.5 text-xs font-semibold text-ink-700 shadow-sm transition hover:bg-brand-50 hover:text-brand-700">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M8 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z"/><path d="M6 3a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2 3 3 0 01-3 3H9a3 3 0 01-3-3z"/></svg>
                                <span>Salin Kode</span>
                            </button>

                            <a href="{{ $affiliateUrl }}" target="_blank" rel="sponsored nofollow noopener" class="btn-primary inline-flex items-center gap-2 px-5 py-2.5 text-xs font-semibold shadow-md hover:shadow-lg">
                                <span>Klaim Diskon di Jagoan Hosting</span>
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none"><path d="M5 10h10M11 5l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
