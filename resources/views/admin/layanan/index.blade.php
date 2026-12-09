@extends('admin.layouts.app')

@section('title', 'Layanan & Produk')
@section('page-title', 'Manajemen Layanan & Produk')
@section('page-subtitle', 'Kelola daftar layanan utama, harga, deskripsi, dan portofolio terkait')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Search & Filter -->
        <form action="{{ route('admin.layanan.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
            <div class="relative w-full sm:w-72">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari layanan, kode, slug..." class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="kategori" onchange="this.form.submit()" class="w-full sm:w-48 py-2 text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $kat)
                    <option value="{{ $kat->id_kategori }}" {{ $kategori == $kat->id_kategori ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </form>

        <!-- Create Button -->
        <a href="{{ route('admin.layanan.create') }}" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs transition shadow-sm flex items-center justify-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Layanan Baru</span>
        </a>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 font-bold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3.5 px-4 w-16">Foto</th>
                        <th class="py-3.5 px-4">Nama Layanan</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Harga Mulai</th>
                        <th class="py-3.5 px-4 text-center">Galeri Terkait</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($layananList as $srv)
                        @php
                            $harga = optional($srv->harga->first())->harga ?? null;
                            $galleryCount = is_array($srv->gallery) ? count($srv->gallery) : 0;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Image -->
                            <td class="py-3 px-4">
                                <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden border border-slate-200 shrink-0">
                                    @if (!empty($srv->image_produk))
                                        <img src="{{ asset('img/product/' . $srv->image_produk) }}" alt="{{ $srv->nama_produk }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-[10px] text-slate-400">No Img</div>
                                    @endif
                                </div>
                            </td>

                            <!-- Name & Slug -->
                            <td class="py-3 px-4">
                                <a href="{{ route('admin.layanan.edit', $srv->id_produk) }}" class="font-bold text-slate-900 hover:text-brand-600 block text-sm">
                                    {{ $srv->nama_produk }}
                                </a>
                                <div class="flex items-center gap-2 mt-0.5 text-slate-400 text-[11px]">
                                    <span class="font-mono text-slate-500">{{ $srv->kode_produk }}</span>
                                    <span>&bull;</span>
                                    <span class="font-mono text-slate-500">/layanan/{{ $srv->slug_produk }}</span>
                                </div>
                            </td>

                            <!-- Category -->
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-medium">
                                    {{ optional($srv->kategori)->nama_kategori ?: '-' }}
                                </span>
                            </td>

                            <!-- Price -->
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                @if ($harga)
                                    Rp{{ number_format($harga, 0, ',', '.') }}
                                @else
                                    <span class="text-slate-400 font-normal">Hubungi Sales</span>
                                @endif
                            </td>

                            <!-- Gallery Count -->
                            <td class="py-3 px-4 text-center">
                                @if ($galleryCount > 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $galleryCount }} Foto
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px]">Belum ada</span>
                                @endif
                            </td>

                            <!-- Status Toggle -->
                            <td class="py-3 px-4 text-center">
                                <form action="{{ route('admin.layanan.toggle-status', $srv->id_produk) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-bold transition {{ $srv->is_available === 'Y' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}">
                                        {{ $srv->is_available === 'Y' ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>

                            <!-- Actions -->
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ url('/layanan/' . $srv->slug_produk) }}" target="_blank" class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:text-brand-600 hover:bg-slate-50 transition" title="Lihat Halaman Live">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                    <a href="{{ route('admin.layanan.edit', $srv->id_produk) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.layanan.destroy', $srv->id_produk) }}" method="POST" onsubmit="return confirm('Hapus layanan {{ $srv->nama_produk }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 px-4 text-center text-slate-400">
                                Tidak ada layanan ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($layananList->hasPages())
            <div class="p-4 border-t border-slate-200/80 bg-slate-50">
                {{ $layananList->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
