@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden bg-white pt-32 pb-24 sm:pt-40 sm:pb-32">
    <!-- Ambient Background Glow & Gradients -->
    <div class="pointer-events-none absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80" aria-hidden="true">
        <div class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-brand-400/30 via-emerald-300/20 to-teal-400/20 opacity-30 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]"></div>
    </div>
    <div class="pointer-events-none absolute right-0 top-1/3 -z-10 h-96 w-96 rounded-full bg-brand-500/10 blur-3xl"></div>

    <div class="container-app">
        <!-- Hero Section -->
        <div class="mx-auto max-w-4xl text-center">
            <div class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50/80 px-4 py-1.5 text-xs font-semibold text-brand-800 shadow-sm backdrop-blur-sm sm:text-sm">
                <span class="flex h-2 w-2 rounded-full bg-brand-600 animate-pulse"></span>
                <span>Program Afiliasi &amp; Kemitraan Resmi Azolatekno</span>
            </div>

            <h1 class="mt-8 font-display text-4xl font-extrabold tracking-tight text-ink-950 sm:text-5xl lg:text-6xl lg:leading-[1.15]">
                Dapatkan Komisi <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 via-emerald-600 to-teal-600">10% Bersih</span> Tiap Rekomendasi Klien Website &amp; SEO
            </h1>

            <p class="mt-6 text-base text-ink-600 sm:text-lg sm:leading-relaxed max-w-2xl mx-auto">
                Raih penghasilan pasif tanpa modal, tanpa stok barang, dan tanpa repot melayani teknis. Cukup rekomendasikan kebutuhan website, SEO, atau AI rekan Anda ke Azolatekno. Setiap deal terjadi, komisi 10% langsung masuk ke saldo Anda.
            </p>

            <!-- CTA Area -->
            <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                @if(session()->has('affiliate_id') && $currentAffiliate)
                    <a href="{{ route('affiliate.dashboard') }}" class="btn-primary w-full sm:w-auto text-base px-8 py-4 shadow-xl shadow-brand-600/25 hover:shadow-brand-600/35">
                        <svg class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                        Buka Dashboard Afiliasi Saya &rarr;
                    </a>
                @else
                    <a href="{{ route('affiliate.auth.google') }}" class="group relative flex w-full sm:w-auto items-center justify-center gap-3.5 rounded-2xl border-2 border-ink-200/80 bg-white px-8 py-4 text-sm sm:text-base font-bold text-ink-900 shadow-soft-lg hover:border-brand-500 hover:shadow-xl transition-all duration-200 active:scale-[0.98]">
                        <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                        </svg>
                        <span>Daftar / Masuk Akun Google (1 Detik)</span>
                    </a>
                @endif
                <a href="#kalkulator" class="btn-outline w-full sm:w-auto text-sm sm:text-base py-4 px-6 border-ink-200 hover:border-brand-500 hover:text-brand-700">
                    Hitung Potensi Komisi &darr;
                </a>
            </div>
            <p class="mt-3 text-xs text-ink-400">100% Gratis • Tanpa Modal • Langsung Dapatkan Link Referral</p>

            <!-- 4 Modern Highlight Cards -->
            <div class="mt-14 grid grid-cols-2 gap-3.5 text-left sm:grid-cols-4 sm:gap-5">
                <div class="rounded-2xl border border-brand-100 bg-gradient-to-br from-brand-50/70 to-white p-4 sm:p-5 shadow-soft transition-transform hover:-translate-y-1">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-600 text-white font-bold text-sm shadow-sm">
                        %
                    </div>
                    <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-ink-400">Komisi Deal</p>
                    <p class="mt-0.5 text-lg font-black text-brand-700 sm:text-xl">10% Bersih</p>
                    <p class="mt-1 text-[11px] text-ink-500">Mulai Rp 120rb – Rp 2,5jt+ / deal</p>
                </div>

                <div class="rounded-2xl border border-ink-100 bg-white p-4 sm:p-5 shadow-soft transition-transform hover:-translate-y-1">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-ink-100 text-ink-800 font-bold text-sm">
                        <svg class="h-5 w-5 text-emerald-600" viewBox="0 0 24 24" fill="none"><path d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-1.954-.599-1.008-.758-1.008-1.986 0-2.744.97-.73 2.513-.73 3.483 0L14 9M12 3a9 9 0 100 18 9 9 0 000-18z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-ink-400">Minimal Cair</p>
                    <p class="mt-0.5 text-lg font-black text-ink-900 sm:text-xl">Rp 250.000</p>
                    <p class="mt-1 text-[11px] text-ink-500">Tarik kapan saja ke rekening</p>
                </div>

                <div class="rounded-2xl border border-ink-100 bg-white p-4 sm:p-5 shadow-soft transition-transform hover:-translate-y-1">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-ink-100 text-ink-800 font-bold text-sm">
                        <svg class="h-5 w-5 text-teal-600" viewBox="0 0 24 24" fill="none"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-ink-400">Masa Cookie</p>
                    <p class="mt-0.5 text-lg font-black text-ink-900 sm:text-xl">30 Hari Penuh</p>
                    <p class="mt-1 text-[11px] text-ink-500">Pelacakan referral tetap valid</p>
                </div>

                <div class="rounded-2xl border border-ink-100 bg-white p-4 sm:p-5 shadow-soft transition-transform hover:-translate-y-1">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-ink-100 text-ink-800 font-bold text-sm">
                        <svg class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="none"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-ink-400">Metode Cair</p>
                    <p class="mt-0.5 text-lg font-black text-ink-900 sm:text-xl">Semua Bank</p>
                    <p class="mt-1 text-[11px] text-ink-500">BCA, BRI, Mandiri &amp; e-Wallet</p>
                </div>
            </div>
        </div>

        <!-- Interactive Calculator Section -->
        <div id="kalkulator" class="mt-24 scroll-mt-28 sm:mt-32">
            <div class="mx-auto max-w-3xl overflow-hidden rounded-3xl border border-brand-100 bg-white p-6 shadow-soft-lg sm:p-10">
                <div class="text-center">
                    <span class="eyebrow">Simulasi Penghasilan Nyata</span>
                    <h2 class="mt-3 font-display text-2xl font-bold text-ink-950 sm:text-3xl">Berapa Penghasilan yang Bisa Anda Dapatkan?</h2>
                    <p class="mt-2 text-sm text-ink-600 max-w-lg mx-auto">
                        Geser slider di bawah atau klik paket populer untuk melihat simulasi komisi 10% yang langsung Anda kantongi saat deal terjadi.
                    </p>
                </div>

                <div class="mt-8 space-y-6">
                    <!-- Slider Box -->
                    <div class="rounded-2xl border border-ink-100 bg-ink-50/40 p-5 sm:p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink-500">Nilai Deal / Pembayaran Klien</span>
                            <span id="deal-display" class="font-display text-2xl font-extrabold text-ink-950">Rp 2.100.000</span>
                        </div>

                        <!-- Styled Range Slider -->
                        <div class="mt-4">
                            <input id="deal-slider" type="range" min="1000000" max="25000000" step="500000" value="2100000"
                                class="w-full h-3 bg-ink-200 rounded-lg appearance-none cursor-pointer accent-brand-600 focus:outline-none">
                            <div class="mt-2 flex justify-between text-xs font-medium text-ink-400">
                                <span>Rp 1 Juta</span>
                                <span>Rp 5 Juta</span>
                                <span>Rp 15 Juta</span>
                                <span>Rp 25 Juta+</span>
                            </div>
                        </div>
                    </div>

                    <!-- Result Box - High Impact Fintech Display -->
                    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-700 p-6 sm:p-8 text-center text-white shadow-xl shadow-brand-600/20">
                        <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
                        <p class="text-xs font-bold uppercase tracking-widest text-brand-100">Komisi Bersih Anda (10% Deal)</p>
                        <p id="commission-display" class="mt-2 font-display text-4xl sm:text-6xl font-black tracking-tight text-white drop-shadow-sm">
                            Rp 210.000
                        </p>
                        <div class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-black/20 px-3 py-1 text-xs text-brand-100 backdrop-blur-sm">
                            <svg class="h-4 w-4 text-emerald-300" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Langsung masuk ke saldo akun Anda saat pembayaran klien terverifikasi</span>
                        </div>
                    </div>

                    <!-- Preset Deal Examples -->
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-ink-500 mb-2.5">Pilih Contoh Paket Populer:</p>
                        <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                            <button type="button" onclick="setDeal(1200000)" class="group rounded-xl border border-ink-200 bg-white p-3 text-left transition-all hover:border-brand-500 hover:shadow-soft active:scale-[0.98]">
                                <span class="block text-xs font-medium text-ink-500 group-hover:text-brand-600">Web Landing Page</span>
                                <span class="block text-xs font-bold text-ink-900 mt-1">Rp 1,2 Jt</span>
                                <span class="block text-[11px] font-semibold text-brand-600 mt-0.5">Komisi: Rp 120.000</span>
                            </button>

                            <button type="button" onclick="setDeal(2100000)" class="group rounded-xl border-2 border-brand-500 bg-brand-50/50 p-3 text-left shadow-soft transition-all hover:shadow-md active:scale-[0.98]">
                                <div class="flex items-center justify-between">
                                    <span class="block text-xs font-semibold text-brand-700">Company Pro</span>
                                    <span class="rounded bg-brand-600 px-1 py-0.2 text-[9px] font-bold text-white uppercase">Laris</span>
                                </div>
                                <span class="block text-xs font-bold text-brand-950 mt-1">Rp 2,1 Jt</span>
                                <span class="block text-[11px] font-bold text-brand-700 mt-0.5">Komisi: Rp 210.000</span>
                            </button>

                            <button type="button" onclick="setDeal(3500000)" class="group rounded-xl border border-ink-200 bg-white p-3 text-left transition-all hover:border-brand-500 hover:shadow-soft active:scale-[0.98]">
                                <span class="block text-xs font-medium text-ink-500 group-hover:text-brand-600">Toko Online Custom</span>
                                <span class="block text-xs font-bold text-ink-900 mt-1">Rp 3,5 Jt</span>
                                <span class="block text-[11px] font-semibold text-brand-600 mt-0.5">Komisi: Rp 350.000</span>
                            </button>

                            <button type="button" onclick="setDeal(6000000)" class="group rounded-xl border border-ink-200 bg-white p-3 text-left transition-all hover:border-brand-500 hover:shadow-soft active:scale-[0.98]">
                                <span class="block text-xs font-medium text-ink-500 group-hover:text-brand-600">Paket Web + SEO Tahunan</span>
                                <span class="block text-xs font-bold text-ink-900 mt-1">Rp 6,0 Jt</span>
                                <span class="block text-[11px] font-semibold text-brand-600 mt-0.5">Komisi: Rp 600.000</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Keunggulan Program Afiliasi (Why Join) -->
        <div class="mt-24 sm:mt-32">
            <div class="text-center max-w-xl mx-auto">
                <span class="eyebrow">Mengapa Bermitra dengan Azolatekno?</span>
                <h2 class="mt-3 font-display text-3xl font-bold text-ink-950">Solusi Termudah Tambah Penghasilan</h2>
                <p class="mt-2 text-sm text-ink-600">Fokus Anda hanya merekomendasikan. Seluruh proses teknis, pengerjaan, dan dukungan klien kami selesaikan hingga tuntas.</p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="card p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-ink-900">100% Gratis Selamanya</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-500">Tanpa biaya pendaftaran, tanpa iuran bulanan, dan tanpa skema tersembunyi. Murni bagi hasil bisnis.</p>
                </div>

                <div class="card p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"><path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-ink-900">Bebas Urusan Teknis</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-500">Anda tidak perlu paham coding atau server. Tim Azolatekno yang berkonsultasi, mendesain, dan membangun website klien.</p>
                </div>

                <div class="card p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-600">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-ink-900">Pelacakan Otomatis</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-500">Cookie 30 hari + auto-tag chat WhatsApp memastikan setiap klien yang Anda bawa tetap tercatat sebagai referral Anda.</p>
                </div>

                <div class="card p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-ink-900">Pencairan Pasti &amp; Cepat</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-500">Cukup capai minimal Rp 250.000, komisi langsung ditransfer via BI-Fast ke rekening bank atau dompet digital Anda.</p>
                </div>
            </div>
        </div>

        <!-- How It Works (3 Steps) -->
        <div class="mt-24 sm:mt-32">
            <div class="text-center max-w-xl mx-auto">
                <span class="eyebrow">Cara Kerja Praktis</span>
                <h2 class="mt-3 font-display text-3xl font-bold text-ink-950">3 Langkah Mudah Menghasilkan Uang</h2>
                <p class="mt-2 text-sm text-ink-600">Alur sederhana yang bisa dijalankan siapa saja, bahkan sambil bekerja atau kuliah.</p>
            </div>

            <div class="mt-14 grid gap-8 md:grid-cols-3">
                <div class="relative rounded-3xl border border-ink-100 bg-white p-8 shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-600 text-white font-extrabold text-xl font-display shadow-md shadow-brand-600/30">
                        1
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-ink-900">Login dengan Google</h3>
                    <p class="mt-2 text-sm text-ink-600 leading-relaxed">
                        Cukup 1 klik via akun Gmail. Sistem langsung menerbitkan kode referral unik dan membuka dashboard pantau saldo Anda secara instan.
                    </p>
                </div>

                <div class="relative rounded-3xl border border-ink-100 bg-white p-8 shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-600 text-white font-extrabold text-xl font-display shadow-md shadow-brand-600/30">
                        2
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-ink-900">Bagikan Link / Rekomendasikan</h3>
                    <p class="mt-2 text-sm text-ink-600 leading-relaxed">
                        Bagikan link Anda ke teman kantor, grup WhatsApp UMKM, status, atau media sosial saat ada yang membutuhkan website, toko online, atau SEO.
                    </p>
                </div>

                <div class="relative rounded-3xl border border-ink-100 bg-white p-8 shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-600 text-white font-extrabold text-xl font-display shadow-md shadow-brand-600/30">
                        3
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-ink-900">Deal &amp; Cairkan Komisi</h3>
                    <p class="mt-2 text-sm text-ink-600 leading-relaxed">
                        Saat klien setuju dan membayar, komisi 10% masuk ke saldo Anda. Capai saldo minimal Rp 250.000, lalu klik tombol Tarik Saldo ke rekening Anda!
                    </p>
                </div>
            </div>
        </div>

        <!-- Rules & Payout Policy -->
        <div class="mt-20 overflow-hidden rounded-3xl border border-amber-200/90 bg-gradient-to-br from-amber-50/90 via-amber-50/50 to-white p-6 sm:p-10 shadow-soft">
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-white shadow-md shadow-amber-500/20">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"><path d="M12 9v4m0 4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <h3 class="font-display text-xl font-bold text-amber-950">
                        Ketentuan Transparansi Komisi &amp; Pencairan Dana
                    </h3>
                    <p class="mt-1 text-xs text-amber-800">
                        Kami mengedepankan keterbukaan dan kepastian hak komisi bagi seluruh mitra affiliasi.
                    </p>
                </div>
            </div>

            <div class="mt-6 grid gap-3 text-sm text-amber-950 sm:grid-cols-2">
                <div class="rounded-2xl border border-amber-200/60 bg-white/80 p-4">
                    <p class="font-bold text-ink-900">💰 Besaran Komisi 10%</p>
                    <p class="mt-1 text-xs text-ink-600 leading-relaxed">Dihitung dari total nilai deal jasa bersih yang disepakati dan dibayarkan klien ke Azolatekno.</p>
                </div>

                <div class="rounded-2xl border border-amber-200/60 bg-white/80 p-4">
                    <p class="font-bold text-ink-900">⚡ Minimal Pencairan Rp 250.000</p>
                    <p class="mt-1 text-xs text-ink-600 leading-relaxed">Pengajuan penarikan dana dapat dilakukan setiap kali saldo yang siap ditarik mencapai minimal Rp 250.000.</p>
                </div>

                <div class="rounded-2xl border border-amber-200/60 bg-white/80 p-4">
                    <p class="font-bold text-ink-900">🏦 Biaya Admin Bank (Ditanggung Mitra)</p>
                    <p class="mt-1 text-xs text-ink-600 leading-relaxed">Biaya transfer antar-bank (Rp 2.500 via BI-Fast) ditanggung oleh affiliator dan dipotong otomatis dari jumlah penarikan.</p>
                </div>

                <div class="rounded-2xl border border-amber-200/60 bg-white/80 p-4">
                    <p class="font-bold text-ink-900">⏱️ Proses Transfer Cepat 1x24 Jam</p>
                    <p class="mt-1 text-xs text-ink-600 leading-relaxed">Dana ditransfer ke rekening bank (BCA, Mandiri, BRI, BNI, dll) atau e-Wallet dalam waktu maksimal 1x24 jam kerja.</p>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="mt-24 sm:mt-32 max-w-3xl mx-auto">
            <div class="text-center">
                <span class="eyebrow">Tanya Jawab</span>
                <h2 class="mt-3 font-display text-3xl font-bold text-ink-950">Pertanyaan yang Sering Diajukan</h2>
            </div>

            <div class="mt-10 space-y-4">
                <div class="rounded-2xl border border-ink-100 bg-white p-5 shadow-soft">
                    <h4 class="font-bold text-ink-900 text-base">Bagaimana jika klien menghubungi admin lewat WhatsApp bukan lewat link?</h4>
                    <p class="mt-2 text-sm text-ink-600 leading-relaxed">
                        Sistem kami otomatis menambahkan tag referral <code class="rounded bg-brand-50 px-1 py-0.5 text-xs font-mono text-brand-700">[Ref: KODE]</code> ke pesan WhatsApp ketika calon klien mengklik tombol kontak di website kami. Selain itu, Anda juga dapat menginformasikan nama atau nomor kontak calon klien kepada kami agar dicatat secara manual.
                    </p>
                </div>

                <div class="rounded-2xl border border-ink-100 bg-white p-5 shadow-soft">
                    <h4 class="font-bold text-ink-900 text-base">Kapan komisi saya masuk ke saldo?</h4>
                    <p class="mt-2 text-sm text-ink-600 leading-relaxed">
                        Komisi langsung dicatat ke saldo dashboard affiliator Anda segera setelah klien melakukan pembayaran (DP atau lunas) dan diverifikasi oleh admin.
                    </p>
                </div>

                <div class="rounded-2xl border border-ink-100 bg-white p-5 shadow-soft">
                    <h4 class="font-bold text-ink-900 text-base">Apakah ada target penjualan bulanan?</h4>
                    <p class="mt-2 text-sm text-ink-600 leading-relaxed">
                        Sama sekali tidak ada. Akun Anda aktif selamanya tanpa target kuota penjualan. Kapanpun Anda berhasil merekomendasikan klien, hak komisi 10% tetap menjadi milik Anda.
                    </p>
                </div>
            </div>
        </div>

        <!-- Bottom Banner CTA -->
        <div class="mt-24 text-center sm:mt-32">
            <div class="relative mx-auto max-w-4xl overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-700 p-8 sm:p-14 text-white shadow-soft-lg">
                <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
                <div class="pointer-events-none absolute -left-20 -bottom-20 h-64 w-64 rounded-full bg-emerald-400/20 blur-3xl"></div>

                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-brand-100 backdrop-blur-md">
                    ⚡ Gabung Gratis Hari Ini
                </span>
                <h2 class="mt-4 font-display text-3xl font-extrabold tracking-tight sm:text-4xl text-white">
                    Mulai Hasilkan Passive Income Bersama Azolatekno
                </h2>
                <p class="mt-3 text-sm sm:text-base text-brand-100 max-w-xl mx-auto leading-relaxed">
                    Setiap pebisnis di sekitar Anda membutuhkan website dan ranking Google yang bagus. Jadilah jembatan solusi dan nikmati komisi 10% tiap kali ada deal.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                    @if(session()->has('affiliate_id') && $currentAffiliate)
                        <a href="{{ route('affiliate.dashboard') }}" class="btn bg-white text-brand-700 font-bold px-8 py-4 shadow-lg hover:bg-brand-50 transition">
                            Buka Dashboard Saya &rarr;
                        </a>
                    @else
                        <a href="{{ route('affiliate.auth.google') }}" class="flex items-center gap-3 rounded-2xl bg-white px-8 py-4 text-sm sm:text-base font-bold text-ink-900 shadow-xl hover:bg-ink-50 transition active:scale-[0.98]">
                            <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                            </svg>
                            <span>Daftar / Masuk Akun Google Sekarang</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts-bottom')
<script>
function formatRupiah(num) {
    return 'Rp ' + Number(num).toLocaleString('id-ID');
}

var slider = document.getElementById('deal-slider');
var dealDisplay = document.getElementById('deal-display');
var commissionDisplay = document.getElementById('commission-display');

function updateCommission() {
    if (!slider) return;
    var val = Number(slider.value);
    if (dealDisplay) dealDisplay.textContent = formatRupiah(val);
    var comm = Math.round(val * 0.10);
    if (commissionDisplay) commissionDisplay.textContent = formatRupiah(comm);
}

if (slider) {
    slider.addEventListener('input', updateCommission);
}

function setDeal(amount) {
    if (slider) {
        slider.value = amount;
        updateCommission();
    }
}
</script>
@endpush
@endsection
