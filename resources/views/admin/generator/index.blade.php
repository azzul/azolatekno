@extends('admin.layouts.app')

@section('title', 'Sitemap & LLMs AI Generator')
@section('page-title', 'Generator SEO & Panduan AI')
@section('page-subtitle', 'Perbarui sitemap Google dan berkas instruksi LLMs.txt untuk AI crawler')

@section('content')
<div class="space-y-8" x-data="{ tab: 'sitemap' }">

    <!-- Hero Card with All-in-One Generator -->
    <div class="bg-gradient-to-r from-navy-950 via-slate-900 to-navy-900 rounded-3xl p-8 text-white border border-slate-800 shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-brand-500/20 text-brand-400 border border-brand-500/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Pusat Distribusi Indeks
            </span>
            <h2 class="text-2xl font-bold tracking-tight text-white">Sinkronisasi Otomatis Google &amp; AI LLMs</h2>
            <p class="text-xs text-slate-300 leading-relaxed">
                Setiap kali Anda menambah atau mengubah Halaman Layanan, Konten SEO, atau Artikel, cukup klik tombol di samping untuk menghasilkan kembali <strong class="text-white">sitemap.xml</strong>, <strong class="text-white">llms.txt</strong>, serta membersihkan seluruh cache website dalam hitungan detik.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 shrink-0 w-full md:w-auto">
            <form action="{{ route('admin.generator.all') }}" method="POST" class="w-full sm:w-auto">
                @csrf
                <button type="submit" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-lg shadow-brand-600/30 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 animate-spin-reverse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Update Semua Sekaligus</span>
                </button>
            </form>

            <form action="{{ route('admin.generator.clear-cache') }}" method="POST" class="w-full sm:w-auto">
                @csrf
                <button type="submit" class="w-full sm:w-auto px-5 py-3.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-xs border border-slate-700 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Hanya Bersihkan Cache</span>
                </button>
            </form>
        </div>
    </div>

    <!-- 3 Generator Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Card 1: Sitemap.xml -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-100">
                        Google Search
                    </span>
                    <a href="{{ $sitemapInfo['url'] }}" target="_blank" class="text-xs font-semibold text-brand-600 hover:underline flex items-center gap-1">
                        <span>Buka XML</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
                <h3 class="text-base font-bold text-slate-900">sitemap.xml</h3>
                <p class="text-xs text-slate-500 mt-1">Peta situs standar mesin pencari Google, Bing, dan Yandex.</p>

                <div class="mt-5 space-y-2 text-xs text-slate-600 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Status File:</span>
                        <span class="font-semibold {{ $sitemapInfo['exists'] ? 'text-emerald-600' : 'text-red-500' }}">
                            {{ $sitemapInfo['exists'] ? 'Tersedia' : 'Belum Ada' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Terakhir Update:</span>
                        <span class="font-medium text-slate-700">{{ $sitemapInfo['modified'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Ukuran File:</span>
                        <span class="font-mono text-slate-700">{{ $sitemapInfo['size'] }}</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.generator.sitemap') }}" method="POST" class="mt-6">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Perbarui sitemap.xml</span>
                </button>
            </form>
        </div>

        <!-- Card 2: llms.txt -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-brand-50 text-brand-700 border border-brand-100">
                        AI Crawler
                    </span>
                    <a href="{{ $llmsInfo['url'] }}" target="_blank" class="text-xs font-semibold text-brand-600 hover:underline flex items-center gap-1">
                        <span>Buka Teks</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
                <h3 class="text-base font-bold text-slate-900">llms.txt</h3>
                <p class="text-xs text-slate-500 mt-1">Panduan ringkas standar llmstxt.org untuk AI bot (ChatGPT, Claude, Gemini).</p>

                <div class="mt-5 space-y-2 text-xs text-slate-600 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Status File:</span>
                        <span class="font-semibold {{ $llmsInfo['exists'] ? 'text-emerald-600' : 'text-red-500' }}">
                            {{ $llmsInfo['exists'] ? 'Tersedia' : 'Belum Ada' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Terakhir Update:</span>
                        <span class="font-medium text-slate-700">{{ $llmsInfo['modified'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Ukuran File:</span>
                        <span class="font-mono text-slate-700">{{ $llmsInfo['size'] }}</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.generator.llms') }}" method="POST" class="mt-6">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Perbarui llms.txt</span>
                </button>
            </form>
        </div>

        <!-- Card 3: llms-full.txt -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-purple-50 text-purple-700 border border-purple-100">
                        AI Kontekstual Lengkap
                    </span>
                    <a href="{{ $llmsFullInfo['url'] }}" target="_blank" class="text-xs font-semibold text-brand-600 hover:underline flex items-center gap-1">
                        <span>Buka Teks</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
                <h3 class="text-base font-bold text-slate-900">llms-full.txt</h3>
                <p class="text-xs text-slate-500 mt-1">Dokumentasi penuh konten layanan &amp; profil Azolatekno untuk agen AI.</p>

                <div class="mt-5 space-y-2 text-xs text-slate-600 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Status File:</span>
                        <span class="font-semibold {{ $llmsFullInfo['exists'] ? 'text-emerald-600' : 'text-red-500' }}">
                            {{ $llmsFullInfo['exists'] ? 'Tersedia' : 'Belum Ada' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Terakhir Update:</span>
                        <span class="font-medium text-slate-700">{{ $llmsFullInfo['modified'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Ukuran File:</span>
                        <span class="font-mono text-slate-700">{{ $llmsFullInfo['size'] }}</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.generator.llms') }}" method="POST" class="mt-6">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-semibold text-xs transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Perbarui llms-full.txt</span>
                </button>
            </form>
        </div>

    </div>

    <!-- Live File Preview -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Intip Isi Berkas (Live Preview)</h3>
                <p class="text-xs text-slate-500">Melihat cuplikan struktur berkas yang saat ini aktif di server</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" @click="tab = 'sitemap'" :class="tab === 'sitemap' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                    sitemap.xml
                </button>
                <button type="button" @click="tab = 'llms'" :class="tab === 'llms' ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                    llms.txt
                </button>
            </div>
        </div>

        <div class="mt-4">
            <div x-show="tab === 'sitemap'" class="bg-slate-900 text-slate-200 p-5 rounded-2xl font-mono text-xs overflow-x-auto max-h-96 custom-scrollbar">
                <pre>{{ $sitemapInfo['preview'] ?: 'Berkas sitemap.xml belum dibuat. Silakan klik tombol perbarui di atas.' }}</pre>
            </div>
            <div x-show="tab === 'llms'" x-cloak class="bg-slate-900 text-slate-200 p-5 rounded-2xl font-mono text-xs overflow-x-auto max-h-96 custom-scrollbar">
                <pre>{{ $llmsInfo['preview'] ?: 'Berkas llms.txt belum dibuat. Silakan klik tombol perbarui di atas.' }}</pre>
            </div>
        </div>
    </div>

</div>
@endsection
