@extends('admin.layouts.app')

@section('title', 'Konten Statis')
@section('page-title', 'Manajemen Konten Statis')
@section('page-subtitle', 'Kelola teks statis dan bagian konten website')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.konten.index') }}" method="GET" class="w-full sm:w-80">
            <div class="relative">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau judul konten..." class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </form>

        <a href="{{ route('admin.konten.create') }}" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs transition shadow-sm flex items-center justify-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Konten Baru</span>
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 font-bold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3.5 px-4">Nama Konten</th>
                        <th class="py-3.5 px-4">Judul</th>
                        <th class="py-3.5 px-4">Cuplikan Isi</th>
                        <th class="py-3.5 px-4">Diperbarui</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($kontens as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-4 font-mono font-semibold text-slate-900">
                                {{ $item->nama_konten }}
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-800">
                                {{ $item->judul }}
                            </td>
                            <td class="py-3 px-4 text-slate-500 max-w-md truncate">
                                {{ strip_tags($item->konten) }}
                            </td>
                            <td class="py-3 px-4 text-slate-400 text-[11px]">
                                {{ $item->updated_at ? $item->updated_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.konten.edit', $item->id_konten) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.konten.destroy', $item->id_konten) }}" method="POST" onsubmit="return confirm('Hapus konten {{ $item->nama_konten }}?')">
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
                            <td colspan="5" class="py-8 px-4 text-center text-slate-400">
                                Belum ada konten statis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kontens->hasPages())
            <div class="p-4 border-t border-slate-200/80 bg-slate-50">
                {{ $kontens->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
