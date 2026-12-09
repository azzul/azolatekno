@php
    $isEdit = isset($layanan->id_produk) && $layanan->id_produk;
    $existingGallery = is_array($layanan->gallery) ? $layanan->gallery : (json_decode($layanan->gallery ?? '[]', true) ?? []);
@endphp

<div class="space-y-8" x-data="{
    namaProduk: @js((string) old('nama_produk', $layanan->nama_produk ?? '')),
    slugProduk: @js((string) old('slug_produk', $layanan->slug_produk ?? '')),
    mainImage: @js((string) old('image_produk', $layanan->image_produk ?? '')),
    galleryItems: @js(old('gallery', $existingGallery)),
    autoSlug: {{ $isEdit ? 'false' : 'true' }},
    generateSlug() {
        if (!this.autoSlug) return;
        this.slugProduk = this.namaProduk.toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    },
    addGalleryRow(image = '', caption = '', alt = '') {
        this.galleryItems.push({ image: image, caption: caption, alt: alt });
    },
    removeGalleryRow(index) {
        this.galleryItems.splice(index, 1);
    },
    openGalleryPickerForMain() {
        window.onPhotoSelected = (photo) => {
            this.mainImage = photo.name;
        };
        window.dispatchEvent(new CustomEvent('open-gallery-picker', { detail: { multi: false } }));
    },
    openGalleryPickerForGallery() {
        const addOne = (photo) => {
            if (this.galleryItems.some(item => item.image === photo.path)) return;
            const defaultText = photo.name.replace(/[-_]/g, ' ').replace(/\.[^/.]+$/, '');
            this.addGalleryRow(photo.path, defaultText, defaultText);
        };
        window.onPhotoSelected = addOne;
        window.onPhotosSelected = (photos) => {
            (photos || []).forEach(addOne);
        };
        window.dispatchEvent(new CustomEvent('open-gallery-picker', { detail: { multi: true } }));
    }
}">

    <!-- Section 1: Informasi Dasar Layanan -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="border-b border-slate-100 pb-4">
            <h3 class="text-base font-bold text-slate-900">Informasi Utama Layanan</h3>
            <p class="text-xs text-slate-500">Nama layanan, slug URL, kategori, dan status publikasi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama Layanan -->
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama Layanan / Produk <span class="text-red-500">*</span></label>
                <input type="text" name="nama_produk" x-model="namaProduk" @input="generateSlug()" required placeholder="Contoh: Jasa Pembuatan Website Company Profile" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
            </div>

            <!-- Slug URL -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="text-xs font-bold text-slate-800">Slug URL (/layanan/{slug}) <span class="text-red-500">*</span></label>
                    <label class="text-[11px] text-slate-500 flex items-center gap-1 cursor-pointer">
                        <input type="checkbox" x-model="autoSlug" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        <span>Auto sync</span>
                    </label>
                </div>
                <input type="text" name="slug_produk" x-model="slugProduk" required placeholder="jasa-pembuatan-website-company-profile" class="w-full text-xs font-mono rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Kategori</label>
                <select name="id_kategori" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                    <option value="">Pilih Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ old('id_kategori', $layanan->id_kategori ?? '') == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Kode Produk -->
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Kode Layanan (Internal)</label>
                <input type="text" name="kode_produk" value="{{ old('kode_produk', $layanan->kode_produk ?? '') }}" placeholder="Kosongkan untuk otomatis (mis. SRV-ABC123)" class="w-full text-xs font-mono rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
            </div>

            <!-- Harga Mulai Dari -->
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Harga Mulai Dari (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $hargaMin ?? 0) }}" placeholder="1500000" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                <p class="text-[11px] text-slate-400 mt-1">Kosongkan jika ingin sistem menampilkan "Hubungi Sales".</p>
            </div>

            <!-- Status Aktif Toggle -->
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Status Tampil di Website</label>
                <select name="is_available" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                    <option value="Y" {{ old('is_available', $layanan->is_available ?? 'Y') === 'Y' ? 'selected' : '' }}>Aktif (Tampil &amp; Diindeks Google)</option>
                    <option value="N" {{ old('is_available', $layanan->is_available ?? 'Y') === 'N' ? 'selected' : '' }}>Nonaktif (Disembunyikan dari Publik)</option>
                </select>
            </div>
        </div>

        <!-- Spesifikasi / Ringkasan Singkat -->
        <div>
            <label class="block text-xs font-bold text-slate-800 mb-1.5">Ringkasan Layanan (Hero Subtitle / Spesifikasi)</label>
            <textarea name="spesifikasi" rows="2" placeholder="Penjelasan singkat 1-2 kalimat tentang apa yang didapatkan klien..." class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">{{ old('spesifikasi', $layanan->spesifikasi ?? '') }}</textarea>
        </div>

        <!-- Gambar Utama Layanan -->
        <div>
            <label class="block text-xs font-bold text-slate-800 mb-2">Gambar Utama Layanan (Banner Cover)</label>
            <div class="flex flex-col sm:flex-row items-start gap-4">
                <div class="w-32 h-20 rounded-xl bg-slate-100 overflow-hidden border border-slate-200 shrink-0 relative flex items-center justify-center">
                    <template x-if="mainImage">
                        <img :src="mainImage.startsWith('http') ? mainImage : (mainImage.startsWith('img/') ? '{{ asset('') }}' + mainImage : '{{ asset('img/product') }}/' + mainImage)" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!mainImage">
                        <span class="text-[10px] text-slate-400">Belum ada</span>
                    </template>
                </div>
                <div class="flex-1 space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <input type="text" name="image_produk" x-model="mainImage" placeholder="nama-file-gambar.jpg" class="text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500 w-64 font-mono">
                        <button type="button" @click="openGalleryPickerForMain()" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700 transition flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Pilih dari Galeri</span>
                        </button>
                    </div>
                    <div class="text-[11px] text-slate-500">
                        Atau upload file baru langsung dari PC:
                        <input type="file" name="image_file" accept="image/*" class="mt-1 block text-xs text-slate-500 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 2: Deskripsi Lengkap Layanan (HTML) -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Deskripsi Lengkap Layanan (HTML)</h3>
                <p class="text-xs text-slate-500">Konten detail penawaran, fitur, benefit, serta FAQ microdata</p>
            </div>
            <span class="text-xs font-mono text-slate-400">Dukungan tag H2, H3, P, UL, LI, Tabel</span>
        </div>

        <textarea name="long_desc" rows="18" placeholder="Tuliskan detail layanan dalam format HTML..." class="w-full text-xs font-mono leading-relaxed rounded-2xl border-slate-300 focus:border-brand-500 focus:ring-brand-500 p-4">{{ old('long_desc', $layanan->long_desc ?? '') }}</textarea>
    </div>

    <!-- Section 3: FITUR GALERI TERKAIT LAYANAN -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-base font-bold text-slate-900">Galeri Bukti Hasil Pengerjaan Terkait</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200">Fitur Baru</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Tautkan foto portofolio, screenshot dashboard (GMV, analytics, web jadi) untuk ditampilkan di halaman layanan ini.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" @click="openGalleryPickerForGallery()" class="px-3.5 py-2 rounded-xl bg-brand-50 text-brand-700 hover:bg-brand-100 text-xs font-bold transition flex items-center gap-1.5 border border-brand-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>+ Pilih dari Galeri</span>
                </button>
                <button type="button" @click="addGalleryRow()" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>+ Baris Baru</span>
                </button>
            </div>
        </div>

        <!-- Empty State -->
        <template x-if="galleryItems.length === 0">
            <div class="py-10 border-2 border-dashed border-slate-200 rounded-2xl text-center">
                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-xs font-semibold text-slate-600">Belum ada foto bukti pengerjaan yang dicantumkan.</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Klik <strong>"+ Pilih dari Galeri"</strong> untuk memilih dari foto yang sudah ada, atau tambah baris baru.</p>
            </div>
        </template>

        <!-- Repeater List -->
        <div class="space-y-4" x-show="galleryItems.length > 0">
            <template x-for="(item, index) in galleryItems" :key="index">
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col md:flex-row items-start gap-4 transition hover:bg-slate-50">
                    <!-- Photo Thumbnail Preview -->
                    <div class="w-24 h-20 rounded-xl bg-slate-200 overflow-hidden shrink-0 border border-slate-300 relative flex items-center justify-center">
                        <template x-if="item.image">
                            <img :src="item.image.startsWith('http') ? item.image : (item.image.startsWith('img/') || item.image.startsWith('custom-content/') ? '{{ asset('') }}' + item.image : '{{ asset('img/gallery') }}/' + item.image)" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!item.image">
                            <span class="text-[10px] text-slate-400 text-center px-1">Pilih / upload</span>
                        </template>
                    </div>

                    <!-- Inputs -->
                    <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-3 w-full">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Path / Nama Berkas Foto</label>
                            <div class="flex items-center gap-1.5">
                                <input type="text" :name="'gallery[' + index + '][image]'" x-model="item.image" placeholder="img/gallery/nama-foto.jpg" class="w-full text-xs font-mono rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                            </div>
                            <div class="mt-1">
                                <input type="file" :name="'gallery_files[' + index + '][image]'" accept="image/*" class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-0.5 file:px-2 file:rounded file:border-0 file:text-[10px] file:bg-slate-200 file:text-slate-700">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Alt Text Gambar (SEO)</label>
                            <input type="text" :name="'gallery[' + index + '][alt]'" x-model="item.alt" placeholder="Contoh: Portofolio website toko online Azolatekno" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Keterangan / Caption Bukti Proyek</label>
                            <input type="text" :name="'gallery[' + index + '][caption]'" x-model="item.caption" placeholder="Contoh: Bukti Omset TikTok Shop Rp57 Juta dalam 1 Minggu" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                        </div>
                    </div>

                    <!-- Delete Row Button -->
                    <button type="button" @click="removeGalleryRow(index)" class="p-2 rounded-xl text-slate-400 hover:text-red-600 hover:bg-red-50 transition shrink-0" title="Hapus foto ini">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </template>
        </div>
    </div>

    <!-- Section 4: Pengaturan SEO -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="border-b border-slate-100 pb-4">
            <h3 class="text-base font-bold text-slate-900">Optimasi Meta Tags &amp; SEO Google</h3>
            <p class="text-xs text-slate-500">Judul pencarian Google dan kata kunci yang ditargetkan</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Meta Title</label>
                <input type="text" name="judul_meta" value="{{ old('judul_meta', $layanan->judul_meta ?? '') }}" placeholder="Jasa Pembuatan Website Solo Murah &amp; Cepat - Azolatekno" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Meta Keywords</label>
                <input type="text" name="keyword" value="{{ old('keyword', $layanan->keyword ?? '') }}" placeholder="jasa pembuatan website, jasa seo solo, agency digital" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-800 mb-1.5">Meta Description</label>
            <textarea name="desc_meta" rows="2" placeholder="Deskripsi yang muncul di bawah judul di hasil pencarian Google (120-160 karakter ideal)..." class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">{{ old('desc_meta', $layanan->desc_meta ?? '') }}</textarea>
        </div>
    </div>

    <!-- Submit Bottom Bar -->
    <div class="flex items-center justify-between pt-4">
        <a href="{{ route('admin.layanan.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
            &larr; Kembali ke Daftar
        </a>

        <button type="submit" class="px-7 py-3 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-lg shadow-brand-600/30 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ $isEdit ? 'Simpan Perubahan Layanan' : 'Terbitkan Layanan Baru' }}</span>
        </button>
    </div>

</div>
