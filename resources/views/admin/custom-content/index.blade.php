@extends('admin.layouts.app')

@section('title', 'Halaman SEO (Custom Content)')
@section('page-title', 'Halaman Layanan &amp; SEO (Custom Content)')
@section('page-subtitle', 'Kelola halaman pilar SEO, landing page kota, dan artikel konversi berperingkat Google')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Search & Filter -->
        <form action="{{ route('admin.custom-content.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
            <div class="relative w-full sm:w-80">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul, keyword, slug..." class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="kategori" onchange="this.form.submit()" class="w-full sm:w-48 py-2 text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $kat)
                    <option value="{{ $kat }}" {{ $kategori == $kat ? 'selected' : '' }}>
                        {{ $kat }}
                    </option>
                @endforeach
            </select>
        </form>

        <!-- Create Button -->
        <a href="{{ route('admin.custom-content.create') }}" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs transition shadow-sm flex items-center justify-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Buat Halaman SEO Baru</span>
        </a>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 font-bold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3.5 px-4">Judul &amp; URL Slug</th>
                        <th class="py-3.5 px-4">Keyword Utama</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-center">Galeri Bukti</th>
                        <th class="py-3.5 px-4">Diperbarui</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($contents as $item)
                        @php
                            $galleryList = is_array($item->gallery) ? $item->gallery : (json_decode($item->gallery ?? '[]', true) ?? []);
                            $galleryCount = count($galleryList);
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Judul & Slug -->
                            <td class="py-3 px-4 max-w-md">
                                <a href="{{ route('admin.custom-content.edit', $item->id_content) }}" class="font-bold text-slate-900 hover:text-brand-600 block text-sm line-clamp-1">
                                    {{ $item->judul }}
                                </a>
                                <div class="flex items-center gap-2 mt-0.5 text-slate-400 text-[11px]">
                                    <span class="font-mono text-slate-500">/{{ $item->slug_content }}</span>
                                    @if ($item->page_name)
                                        <span>&bull;</span>
                                        <span>{{ $item->page_name }}</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Keyword Utama -->
                            <td class="py-3 px-4">
                                @if ($item->keyword_utama)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 font-semibold text-[11px]">
                                        {{ $item->keyword_utama }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>

                            <!-- Kategori -->
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-medium">
                                    {{ $item->kategori_konten ?: 'Jasa Digital' }}
                                </span>
                            </td>

                            <!-- Galeri Terkait -->
                            <td class="py-3 px-4 text-center">
                                @if ($galleryCount > 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $galleryCount }} Foto
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>

                            <!-- Updated -->
                            <td class="py-3 px-4 text-slate-500 text-[11px]">
                                {{ $item->updated_at ? $item->updated_at->format('d M Y, H:i') : '-' }}
                            </td>

                            <!-- Actions -->
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ url('/' . $item->slug_content) }}" target="_blank" class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:text-brand-600 hover:bg-slate-50 transition" title="Lihat Halaman Live">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                    <a href="{{ route('admin.custom-content.edit', $item->id_content) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.custom-content.destroy', $item->id_content) }}" method="POST" onsubmit="return confirm('Hapus halaman {{ $item->judul }}?')">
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
                            <td colspan="6" class="py-8 px-4 text-center text-slate-400">
                                Tidak ada halaman SEO ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($contents->hasPages())
            <div class="p-4 border-t border-slate-200/80 bg-slate-50">
                {{ $contents->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
