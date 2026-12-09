@extends('admin.layouts.app')

@section('title', 'Manajemen Galeri')
@section('page-title', 'Galeri & Bukti Pengerjaan')
@section('page-subtitle', 'Koleksi foto portofolio, screenshot bukti, dan aset visual Azolatekno')

@section('content')
<div class="space-y-8" x-data="{
    uploadModal: false,
    copyAlert: false,
    copiedText: '',
    copyToClipboard(text) {
        navigator.clipboard.writeText(text);
        this.copiedText = text;
        this.copyAlert = true;
        setTimeout(() => this.copyAlert = false, 3000);
    }
}">

    <!-- Top Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Search -->
        <form action="{{ route('admin.galeri.index') }}" method="GET" class="w-full sm:w-80">
            <div class="relative">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama file foto..." class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </form>

        <!-- Right Buttons -->
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a href="{{ url('/galeri') }}" target="_blank" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5">
                <span>Lihat Galeri Publik</span>
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
            <button type="button" @click="uploadModal = true" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs transition shadow-sm flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Upload Foto Baru</span>
            </button>
        </div>
    </div>

    <!-- Copied Notification -->
    <div x-show="copyAlert" x-cloak class="p-3 bg-emerald-600 text-white text-xs rounded-xl shadow-lg flex items-center gap-2 animate-bounce">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>Path disalin ke clipboard: <strong x-text="copiedText"></strong></span>
    </div>

    <!-- Photo Gallery Grid -->
    @if (empty($files))
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h4 class="text-sm font-bold text-slate-800">Belum ada foto di galeri</h4>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Klik tombol "Upload Foto Baru" untuk mengunggah tangkapan layar bukti pengerjaan, desain, atau foto proyek.</p>
            <button type="button" @click="uploadModal = true" class="mt-4 px-4 py-2 rounded-xl bg-brand-600 text-white text-xs font-semibold hover:bg-brand-500">
                Upload Sekarang
            </button>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
            @foreach ($files as $file)
                <div class="group bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <!-- Image with Lightbox click -->
                    <div class="aspect-square w-full overflow-hidden bg-slate-100 relative cursor-pointer"
                         @click="lightboxSrc = '{{ $file['url'] }}'; lightboxCaption = '{{ $file['name'] }}'; lightboxOpen = true">
                        <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                        <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </div>
                    </div>

                    <!-- Details & Actions -->
                    <div class="p-3 flex-1 flex flex-col justify-between">
                        <p class="text-xs font-bold text-slate-800 truncate" title="{{ $file['name'] }}">{{ $file['name'] }}</p>
                        <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1">
                            <span>{{ $file['size'] }}</span>
                            <span>{{ $file['modified_formatted'] }}</span>
                        </div>

                        <!-- Buttons -->
                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-1">
                            <button type="button" @click="copyToClipboard('{{ $file['path'] }}')" class="px-2 py-1 rounded bg-slate-100 hover:bg-brand-50 hover:text-brand-600 text-[11px] font-semibold text-slate-600 transition flex items-center gap-1" title="Salin Path">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                                <span>Copy Path</span>
                            </button>

                            <form action="{{ route('admin.galeri.destroy') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto {{ $file['name'] }} dari galeri?')">
                                @csrf
                                <input type="hidden" name="filename" value="{{ $file['name'] }}">
                                <button type="submit" class="p-1 rounded text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="Hapus Foto">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Modal Upload -->
    <div x-show="uploadModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="uploadModal = false"></div>
        <div class="relative w-full max-w-lg bg-white rounded-3xl p-6 shadow-2xl z-10">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Upload Foto ke Galeri</h3>
                <button type="button" @click="uploadModal = false" class="text-slate-400 hover:text-slate-600 text-2xl">&times;</button>
            </div>

            <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                <div class="border-2 border-dashed border-slate-300 rounded-2xl p-6 text-center hover:border-brand-500 transition">
                    <svg class="w-10 h-10 text-slate-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <p class="text-xs font-semibold text-slate-700">Pilih satu atau beberapa foto sekaligus</p>
                    <p class="text-[11px] text-slate-400 mt-1">Mendukung format JPG, PNG, WebP, GIF (Maks. 10MB per file)</p>
                    <input type="file" name="images[]" multiple required accept="image/*" class="mt-4 block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="uploadModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white text-xs font-semibold shadow-sm transition">
                        Unggah Foto
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
