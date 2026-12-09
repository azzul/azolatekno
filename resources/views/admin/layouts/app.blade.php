<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') &mdash; Azolatekno</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        navy: {
                            800: '#111e38',
                            900: '#0b1528',
                            950: '#070d1a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #0b1528; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #334155; }
    </style>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased" x-data="{ sidebarOpen: false, pickerOpen: false, pickerMulti: false, pickerCallback: null, lightboxOpen: false, lightboxSrc: '', lightboxCaption: '' }" @open-gallery-picker.window="pickerMulti = Boolean($event.detail && $event.detail.multi); pickerOpen = true" @close-gallery-picker.window="pickerOpen = false">

    <div class="min-h-screen flex">
        <!-- Sidebar Desktop -->
        <aside class="hidden lg:flex flex-col w-72 bg-navy-900 border-r border-slate-800 text-white shrink-0">
            <!-- Brand Logo -->
            <div class="h-20 flex items-center px-6 border-b border-slate-800/80 gap-3">
                <img src="{{ asset('img/azolatekno-square.webp') }}" alt="Azolatekno" class="h-10 w-10 rounded-xl shadow">
                <div>
                    <h1 class="text-base font-bold tracking-tight text-white flex items-center gap-2">
                        Azolatekno
                        <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full bg-brand-600/30 text-brand-400 border border-brand-500/30">Admin</span>
                    </h1>
                    <p class="text-xs text-slate-400">Pusat Kendali Layanan &amp; SEO</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5 custom-scrollbar">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dasbor Utama</span>
                </a>

                <div class="pt-5 pb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Layanan &amp; SEO</div>

                <a href="{{ route('admin.custom-content.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.custom-content.*') ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="flex-1">Halaman SEO (Custom)</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-slate-800 text-slate-300">{{ \App\Models\CustomContent::count() }}</span>
                </a>

                <a href="{{ route('admin.layanan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.layanan.*') ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span class="flex-1">Layanan / Produk</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-slate-800 text-slate-300">{{ \App\Models\Produk::count() }}</span>
                </a>

                <a href="{{ route('admin.konten.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.konten.*') ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                    <span>Konten Statis</span>
                </a>

                <div class="pt-5 pb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Media &amp; Generator</div>

                <a href="{{ route('admin.galeri.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.galeri.*') ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Galeri &amp; Bukti Foto</span>
                </a>

                <a href="{{ route('admin.generator.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.generator.*') ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>Sitemap &amp; LLMs AI</span>
                </a>

                <div class="pt-5 pb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kemitraan</div>

                <a href="{{ route('admin.affiliate.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.affiliate.*') ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span class="flex-1">Mitra Afiliasi</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-slate-800 text-slate-300">{{ \App\Models\Affiliate::count() }}</span>
                </a>
            </div>

            <!-- User Info & Logout -->
            <div class="p-4 border-t border-slate-800/80 bg-navy-950/60">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-brand-600/20 text-brand-400 border border-brand-500/30 flex items-center justify-center font-bold text-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="truncate">
                            <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email ?? '' }}</p>
                        </div>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar" class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-slate-800 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-20 bg-white border-b border-slate-200/80 flex items-center justify-between px-6 sticky top-0 z-20">
                <div class="flex items-center gap-4">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 leading-tight">@yield('page-title', 'Dasbor')</h2>
                        <p class="text-xs text-slate-500 hidden sm:block">@yield('page-subtitle', 'Panel Administrasi Azolatekno')</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition shadow-sm">
                        <span>Buka Website</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    <a href="{{ route('admin.generator.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-50 border border-brand-200 text-xs font-semibold text-brand-700 hover:bg-brand-100 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span class="hidden md:inline">Update Sitemap/LLMs</span>
                    </a>
                </div>
            </header>

            <!-- Flash Message Toast Notification -->
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="m-6 mb-0 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-sm animate-fade-in">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-500 hover:text-emerald-700 font-bold ml-4">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" class="m-6 mb-0 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-red-500 hover:text-red-700 font-bold ml-4">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="m-6 mb-0 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm shadow-sm">
                    <p class="font-bold mb-1">Terdapat kesalahan pengisian formulir:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs text-amber-800">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Body View -->
            <main class="flex-1 p-6 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Drawer -->
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="sidebarOpen = false"></div>
        <div class="fixed inset-y-0 left-0 w-72 bg-navy-900 p-6 flex flex-col text-white shadow-2xl">
            <div class="flex items-center justify-between pb-6 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/azolatekno-square.webp') }}" alt="Azolatekno" class="h-9 w-9 rounded-xl">
                    <span class="font-bold">Azolatekno Admin</span>
                </div>
                <button type="button" @click="sidebarOpen = false" class="text-slate-400 hover:text-white">&times;</button>
            </div>
            <div class="flex-1 overflow-y-auto py-6 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600 text-white' : 'text-slate-300' }}">Dasbor Utama</a>
                <a href="{{ route('admin.custom-content.index') }}" class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.custom-content.*') ? 'bg-brand-600 text-white' : 'text-slate-300' }}">Halaman SEO (Custom)</a>
                <a href="{{ route('admin.layanan.index') }}" class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.layanan.*') ? 'bg-brand-600 text-white' : 'text-slate-300' }}">Layanan / Produk</a>
                <a href="{{ route('admin.konten.index') }}" class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.konten.*') ? 'bg-brand-600 text-white' : 'text-slate-300' }}">Konten Statis</a>
                <a href="{{ route('admin.galeri.index') }}" class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.galeri.*') ? 'bg-brand-600 text-white' : 'text-slate-300' }}">Galeri &amp; Bukti Foto</a>
                <a href="{{ route('admin.generator.index') }}" class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.generator.*') ? 'bg-brand-600 text-white' : 'text-slate-300' }}">Sitemap &amp; LLMs</a>
                <a href="{{ route('admin.affiliate.index') }}" class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.affiliate.*') ? 'bg-brand-600 text-white' : 'text-slate-300' }}">Mitra Afiliasi</a>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" class="pt-4 border-t border-slate-800">
                @csrf
                <button type="submit" class="w-full text-left text-sm text-red-400 hover:text-red-300">Keluar</button>
            </form>
        </div>
    </div>

    <!-- Reusable Modal "Pilih dari Galeri" -->
    <div x-show="pickerOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="pickerOpen = false"></div>
        <div class="relative w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[85vh] z-10" x-data="{
            galleryPhotos: [],
            selectedPhotos: [],
            loading: true,
            filterSearch: '',
            loadGallery() {
                this.loading = true;
                fetch('{{ route('admin.galeri.api-list') }}')
                    .then(res => res.json())
                    .then(data => {
                        this.galleryPhotos = data.data || [];
                        this.loading = false;
                    })
                    .catch(() => { this.loading = false; });
            },
            get filteredPhotos() {
                if (!this.filterSearch) return this.galleryPhotos;
                return this.galleryPhotos.filter(p => p.name.toLowerCase().includes(this.filterSearch.toLowerCase()));
            },
            isSelected(photo) {
                return this.selectedPhotos.some(p => p.path === photo.path);
            },
            selectPhoto(photo) {
                if (!pickerMulti) {
                    if (typeof window.onPhotoSelected === 'function') {
                        window.onPhotoSelected(photo);
                    }
                    pickerOpen = false;
                    return;
                }
                const idx = this.selectedPhotos.findIndex(p => p.path === photo.path);
                if (idx >= 0) {
                    this.selectedPhotos.splice(idx, 1);
                } else {
                    this.selectedPhotos.push(photo);
                }
            },
            selectAllFiltered() {
                this.filteredPhotos.forEach(p => {
                    if (!this.isSelected(p)) {
                        this.selectedPhotos.push(p);
                    }
                });
            },
            confirmMultiSelect() {
                if (typeof window.onPhotosSelected === 'function') {
                    window.onPhotosSelected(this.selectedPhotos);
                } else if (typeof window.onPhotoSelected === 'function') {
                    this.selectedPhotos.forEach(p => window.onPhotoSelected(p));
                }
                this.selectedPhotos = [];
                pickerOpen = false;
            }
        }" x-init="$watch('pickerOpen', value => { if (value) { selectedPhotos = []; filterSearch = ''; loadGallery(); } })">
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Pilih Foto dari Galeri Azolatekno</h3>
                    <p class="text-xs text-slate-500" x-text="pickerMulti ? 'Klik beberapa foto sekaligus untuk memilih banyak, lalu klik tombol Tambahkan.' : 'Klik pada foto yang ingin digunakan untuk halaman ini.'"></p>
                </div>
                <button type="button" @click="pickerOpen = false" class="text-slate-400 hover:text-slate-600 text-2xl font-bold">&times;</button>
            </div>

            <!-- Search & Actions -->
            <div class="p-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <input type="text" x-model="filterSearch" placeholder="Cari nama foto..." class="w-full max-w-md text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                <div class="flex items-center gap-3 shrink-0">
                    <template x-if="pickerMulti && filteredPhotos.length > 0">
                        <div class="flex items-center gap-2">
                            <button type="button" @click="selectAllFiltered()" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-[11px] font-semibold text-slate-700 transition">Pilih Semua</button>
                            <button type="button" x-show="selectedPhotos.length > 0" @click="selectedPhotos = []" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-[11px] font-semibold text-red-600 transition">Reset</button>
                        </div>
                    </template>
                    <a href="{{ route('admin.galeri.index') }}" target="_blank" class="text-xs font-semibold text-brand-600 hover:underline flex items-center gap-1 shrink-0">
                        <span>Upload foto baru ke Galeri</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>

            <!-- Photo Grid -->
            <div class="flex-1 overflow-y-auto p-6 custom-scrollbar">
                <template x-if="loading">
                    <div class="py-12 text-center text-slate-400 text-sm">Memuat koleksi foto galeri...</div>
                </template>

                <template x-if="!loading && filteredPhotos.length === 0">
                    <div class="py-12 text-center text-slate-400 text-sm">Tidak ada foto ditemukan di galeri.</div>
                </template>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4" x-show="!loading && filteredPhotos.length > 0">
                    <template x-for="photo in filteredPhotos" :key="photo.path">
                        <div class="group relative rounded-xl border overflow-hidden cursor-pointer transition"
                             :class="isSelected(photo) ? 'border-brand-600 ring-2 ring-brand-500 bg-brand-50/40' : 'border-slate-200 bg-slate-50 hover:border-brand-500 hover:ring-2 hover:ring-brand-500/20'"
                             @click="selectPhoto(photo)">
                            <div class="aspect-square w-full overflow-hidden bg-slate-100 relative">
                                <img :src="photo.url" :alt="photo.name" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                                <template x-if="pickerMulti">
                                    <div class="absolute top-2 right-2 w-6 h-6 rounded-full flex items-center justify-center border shadow-sm transition"
                                         :class="isSelected(photo) ? 'bg-brand-600 border-brand-600 text-white' : 'bg-white/85 border-slate-300 text-transparent'">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                </template>
                            </div>
                            <div class="p-2 text-[11px] truncate text-slate-700 font-medium" x-text="photo.name"></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3 border-t border-slate-200 bg-slate-50 flex items-center justify-between gap-3">
                <div class="text-xs font-semibold text-slate-600">
                    <span x-show="pickerMulti" x-text="selectedPhotos.length > 0 ? selectedPhotos.length + ' foto dipilih' : 'Belum ada foto dipilih'"></span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="pickerOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">Batal</button>
                    <button type="button" x-show="pickerMulti" :disabled="selectedPhotos.length === 0" @click="confirmMultiSelect()"
                            class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-500 disabled:opacity-40 disabled:cursor-not-allowed text-white text-xs font-bold transition shadow-sm">
                        <span x-text="selectedPhotos.length > 0 ? 'Tambahkan (' + selectedPhotos.length + ') Foto' : 'Tambahkan Foto'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Reusable Lightbox Preview -->
    <div x-show="lightboxOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-sm" @click="lightboxOpen = false">
        <div class="relative max-w-4xl max-h-[90vh] flex flex-col items-center" @click.stop>
            <img :src="lightboxSrc" class="max-w-full max-h-[80vh] rounded-2xl shadow-2xl object-contain">
            <p class="mt-3 text-white text-sm font-medium" x-text="lightboxCaption"></p>
            <button type="button" @click="lightboxOpen = false" class="absolute -top-10 right-0 text-white text-3xl font-bold hover:text-slate-300">&times;</button>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
