@extends('admin.layouts.app')

@section('title', 'Dasbor')
@section('page-title', 'Dasbor Utama')
@section('page-subtitle', 'Ringkasan performa konten, layanan, SEO, dan media Azolatekno')

@section('content')
<div class="space-y-8">

    <!-- Generator Alert Banner if Sitemap or LLMs need update -->
    <div class="rounded-2xl bg-gradient-to-r from-navy-900 to-slate-900 p-6 text-white border border-slate-800 shadow-md flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-brand-500/20 text-brand-400 border border-brand-500/30">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-400 animate-pulse"></span>
                Mesin SEO &amp; AI
            </span>
            <h3 class="text-lg font-bold text-white">Sinkronisasi Sitemap &amp; Data LLMs AI</h3>
            <p class="text-xs text-slate-300 max-w-xl">
                Perbarui berkas <code class="text-amber-400 font-mono">sitemap.xml</code> dan panduan <code class="text-sky-400 font-mono">llms.txt</code> agar Google Search Console dan mesin AI (ChatGPT, Perplexity, Gemini) selalu mengindeks halaman terbaru.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <form action="{{ route('admin.generator.all') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs transition shadow-lg shadow-brand-600/30 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>1-Klik Update Semua</span>
                </button>
            </form>
            <a href="{{ route('admin.generator.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition border border-slate-700">
                Lihat Status
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Halaman SEO (Custom)</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalCustomContent }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Landing &amp; Pilar Keyword</span>
                <a href="{{ route('admin.custom-content.index') }}" class="text-brand-600 font-semibold hover:underline">Kelola &rarr;</a>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Layanan / Produk</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalLayanan }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Katalog Produk &amp; Layanan</span>
                <a href="{{ route('admin.layanan.index') }}" class="text-brand-600 font-semibold hover:underline">Kelola &rarr;</a>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Galeri &amp; Bukti Foto</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $galleryCount }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Foto Siap Pakai &amp; Bukti</span>
                <a href="{{ route('admin.galeri.index') }}" class="text-brand-600 font-semibold hover:underline">Buka Galeri &rarr;</a>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Konten Statis</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalKonten }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Teks Statis Web</span>
                <a href="{{ route('admin.konten.index') }}" class="text-brand-600 font-semibold hover:underline">Kelola &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900 mb-4 uppercase tracking-wider text-slate-500">Aksi Cepat</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <a href="{{ route('admin.custom-content.create') }}" class="p-4 rounded-xl border border-slate-200 hover:border-brand-500 hover:bg-brand-50/50 transition flex flex-col items-center text-center group">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-brand-600 group-hover:text-white flex items-center justify-center transition mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <span class="text-xs font-bold text-slate-800">Buat Halaman SEO</span>
                <span class="text-[11px] text-slate-400 mt-0.5">Tambah slug / landing</span>
            </a>

            <a href="{{ route('admin.layanan.create') }}" class="p-4 rounded-xl border border-slate-200 hover:border-brand-500 hover:bg-brand-50/50 transition flex flex-col items-center text-center group">
                <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 group-hover:bg-brand-600 group-hover:text-white flex items-center justify-center transition mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs font-bold text-slate-800">Tambah Layanan</span>
                <span class="text-[11px] text-slate-400 mt-0.5">Katalog jasa baru</span>
            </a>

            <a href="{{ route('admin.galeri.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-brand-500 hover:bg-brand-50/50 transition flex flex-col items-center text-center group">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-brand-600 group-hover:text-white flex items-center justify-center transition mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                </div>
                <span class="text-xs font-bold text-slate-800">Upload Galeri</span>
                <span class="text-[11px] text-slate-400 mt-0.5">Tambah foto bukti kerja</span>
            </a>

            <form action="{{ route('admin.generator.clear-cache') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full p-4 rounded-xl border border-slate-200 hover:border-red-400 hover:bg-red-50/50 transition flex flex-col items-center text-center group">
                    <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 group-hover:bg-red-600 group-hover:text-white flex items-center justify-center transition mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </div>
                    <span class="text-xs font-bold text-slate-800">Bersihkan Cache</span>
                    <span class="text-[11px] text-slate-400 mt-0.5">Segarkan tampilan web</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Recent Tables (2 Columns) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Column 1: Halaman SEO Terakhir Diperbarui -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Halaman SEO Terakhir Diperbarui</h3>
                    <p class="text-xs text-slate-500">Custom content &amp; landing page</p>
                </div>
                <a href="{{ route('admin.custom-content.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 flex-1">
                @forelse ($recentCustomContents as $content)
                    <div class="p-4 hover:bg-slate-50/80 transition flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <a href="{{ route('admin.custom-content.edit', $content->id_content) }}" class="text-xs font-bold text-slate-800 hover:text-brand-600 truncate block">
                                {{ $content->judul }}
                            </a>
                            <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-400">
                                <span class="font-mono text-slate-500">/{{ $content->slug_content }}</span>
                                <span>&bull;</span>
                                <span>{{ $content->updated_at ? $content->updated_at->diffForHumans() : '-' }}</span>
                                @if (!empty($content->gallery) && count($content->gallery) > 0)
                                    <span class="inline-flex items-center gap-1 text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded text-[10px] font-semibold">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ count($content->gallery) }} Foto
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ url('/' . $content->slug_content) }}" target="_blank" class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:text-brand-600 hover:bg-white text-xs" title="Buka Halaman Live">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                            <a href="{{ route('admin.custom-content.edit', $content->id_content) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                                Edit
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400 text-xs">Belum ada halaman SEO.</div>
                @endforelse
            </div>
        </div>

        <!-- Column 2: Layanan / Produk Terakhir -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Layanan &amp; Produk Aktif</h3>
                    <p class="text-xs text-slate-500">Katalog layanan resmi Azolatekno</p>
                </div>
                <a href="{{ route('admin.layanan.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 flex-1">
                @forelse ($recentLayanan as $srv)
                    <div class="p-4 hover:bg-slate-50/80 transition flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                @if (!empty($srv->image_produk))
                                    <img src="{{ asset('img/product/' . $srv->image_produk) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs">No Img</div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <a href="{{ route('admin.layanan.edit', $srv->id_produk) }}" class="text-xs font-bold text-slate-800 hover:text-brand-600 truncate block">
                                    {{ $srv->nama_produk }}
                                </a>
                                <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-400">
                                    <span class="font-mono text-slate-500">{{ $srv->kode_produk }}</span>
                                    <span>&bull;</span>
                                    <span class="{{ $srv->is_available === 'Y' ? 'text-emerald-600' : 'text-slate-400' }}">
                                        {{ $srv->is_available === 'Y' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                    @if (!empty($srv->gallery) && count($srv->gallery) > 0)
                                        <span class="inline-flex items-center gap-1 text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded text-[10px] font-semibold">
                                            {{ count($srv->gallery) }} Galeri
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ url('/layanan/' . $srv->slug_produk) }}" target="_blank" class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:text-brand-600 hover:bg-white text-xs" title="Buka Halaman Live">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                            <a href="{{ route('admin.layanan.edit', $srv->id_produk) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                                Edit
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400 text-xs">Belum ada layanan.</div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
