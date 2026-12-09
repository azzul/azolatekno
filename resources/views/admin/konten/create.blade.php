@extends('admin.layouts.app')

@section('title', 'Tambah Konten Baru')
@section('page-title', 'Tambah Konten Statis')
@section('page-subtitle', 'Buat teks bagian baru untuk website')

@section('content')
<div class="max-w-4xl bg-white rounded-3xl border border-slate-200/90 p-8 shadow-sm">
    <form action="{{ route('admin.konten.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama Konten (Identifier)</label>
                <input type="text" name="nama_konten" value="{{ old('nama_konten') }}" required placeholder="about_intro / footer_text" class="w-full text-xs font-mono rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Judul</label>
                <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Tentang Azolatekno" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-800 mb-1.5">Isi Konten (HTML / Teks)</label>
            <textarea name="konten" rows="12" required placeholder="Tuliskan isi konten..." class="w-full text-xs font-mono rounded-2xl border-slate-300 focus:border-brand-500 focus:ring-brand-500 p-4">{{ old('konten') }}</textarea>
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
            <a href="{{ route('admin.konten.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                &larr; Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-md">
                Simpan Konten
            </button>
        </div>
    </form>
</div>
@endsection
