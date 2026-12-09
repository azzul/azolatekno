@php
    $isEdit = isset($content->id_content) && $content->id_content;
    $existingFaqs = is_array($content->faq) ? $content->faq : (json_decode($content->faq ?? '[]', true) ?? []);
    $existingGallery = is_array($content->gallery) ? $content->gallery : (json_decode($content->gallery ?? '[]', true) ?? []);
@endphp

<div class="space-y-8" x-data="{
    judul: @js((string) old('judul', $content->judul ?? '')),
    slugContent: @js((string) old('slug_content', $content->slug_content ?? '')),
    shortDesc: @js((string) old('short_desc', $content->short_desc ?? '')),
    keywordUtama: @js((string) old('keyword_utama', $content->keyword_utama ?? '')),
    autoSlug: {{ $isEdit ? 'false' : 'true' }},
    faqs: @js(old('faq', $existingFaqs)),
    galleryItems: @js(old('gallery', $existingGallery)),
    generateSlug() {
        if (!this.autoSlug) return;
        this.slugContent = this.judul.toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    },
    addFaq() {
        this.faqs.push({ pertanyaan: '', jawaban: '' });
    },
    removeFaq(index) {
        this.faqs.splice(index, 1);
    },
    addGalleryRow(image = '', caption = '', alt = '') {
        this.galleryItems.push({ image: image, caption: caption, alt: alt });
    },
    removeGalleryRow(index) {
        this.galleryItems.splice(index, 1);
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
    },
    insertHtmlTag(tag) {
        const textarea = document.getElementById('isi-textarea');
        if (!textarea) return;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selected = textarea.value.substring(start, end);
        let replacement = '';
        if (tag === 'h2') replacement = `<h2>${selected || 'Subheading H2'}</h2>`;
        else if (tag === 'h3') replacement = `<h3>${selected || 'Subheading H3'}</h3>`;
        else if (tag === 'p') replacement = `<p>${selected || 'Teks paragraf baru...'}</p>`;
        else if (tag === 'strong') replacement = `<strong>${selected || 'teks tebal'}</strong>`;
        else if (tag === 'ul') replacement = `<ul>\n  <li>${selected || 'Butir daftar 1'}</li>\n  <li>Butir daftar 2</li>\n</ul>`;
        else if (tag === 'table') replacement = `<table class=\x22w-full\x22>\n  <thead>\n    <tr><th>Fitur</th><th>Keterangan</th></tr>\n  </thead>\n  <tbody>\n    <tr><td>Item 1</td><td>Nilai 1</td></tr>\n  </tbody>\n</table>`;
        else if (tag === 'a') replacement = `<a href=\x22https://azolatekno.com/\x22>${selected || 'Tautan teks'}</a>`;

        textarea.setRangeText(replacement, start, end, 'select');
    }
}">

    <!-- Section 1: Halaman & Meta SEO Dasar -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="border-b border-slate-100 pb-4">
            <h3 class="text-base font-bold text-slate-900">Pengaturan Halaman &amp; URL</h3>
            <p class="text-xs text-slate-500">Judul pencarian Google, alamat URL, dan ringkasan meta</p>
        </div>

        <div class="space-y-5">
            <!-- Judul (Meta Title) -->
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Judul Halaman (Meta Title) <span class="text-red-500">*</span></label>
                <input type="text" name="judul" x-model="judul" @input="generateSlug()" required placeholder="Contoh: Jasa Pembuatan Website Solo Murah &amp; Terpercaya - Azolatekno" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                <p class="text-[11px] text-slate-400 mt-1">Idealnya 50 sampai 65 karakter dan memuat kata kunci utama.</p>
            </div>

            <!-- Slug URL & Nama Halaman Internal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-bold text-slate-800">Slug URL (azolatekno.com/{slug}) <span class="text-red-500">*</span></label>
                        <label class="text-[11px] text-slate-500 flex items-center gap-1 cursor-pointer">
                            <input type="checkbox" x-model="autoSlug" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <span>Auto sync</span>
                        </label>
                    </div>
                    <input type="text" name="slug_content" x-model="slugContent" required placeholder="jasa-pembuatan-website-solo" class="w-full text-xs font-mono rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                    <p class="text-[10px] text-amber-600 mt-1">Jangan ganti slug jika sudah terindeks Google kecuali membuat 301 redirect.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama Halaman (Internal/Breadcrumb)</label>
                    <input type="text" name="page_name" value="{{ old('page_name', $content->page_name ?? '') }}" placeholder="Contoh: Jasa Pembuatan Website Solo" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                </div>
            </div>

            <!-- Meta Description dengan Karakter Counter -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="text-xs font-bold text-slate-800">Meta Description / Ringkasan <span class="text-red-500">*</span></label>
                    <span class="text-[11px] font-mono" :class="shortDesc.length >= 120 && shortDesc.length <= 160 ? 'text-emerald-600 font-bold' : (shortDesc.length > 160 ? 'text-red-500 font-bold' : 'text-slate-400')">
                        <span x-text="shortDesc.length"></span>/160 karakter
                        <span x-show="shortDesc.length >= 120 && shortDesc.length <= 160">&bull; Panjang Ideal!</span>
                    </span>
                </div>
                <textarea name="short_desc" x-model="shortDesc" rows="3" required placeholder="Deskripsi ringkas yang menarik calon klien untuk mengklik dari hasil pencarian Google..." class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">{{ old('short_desc', $content->short_desc ?? '') }}</textarea>
            </div>

            <!-- Keyword Utama & Sampingan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Keyword Utama</label>
                    <input type="text" name="keyword_utama" x-model="keywordUtama" placeholder="contoh: jasa pembuatan website solo" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Keyword Sampingan (Pisahkan dengan koma)</label>
                    <input type="text" name="keyword_sampingan" value="{{ old('keyword_sampingan', $content->keyword_sampingan ?? '') }}" placeholder="bikin website, web developer solo, harga website" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                </div>
            </div>
        </div>
    </div>

    <!-- Section 2: Isi Konten (HTML) -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Isi Konten (HTML Asli)</h3>
                <p class="text-xs text-slate-500">Tulis HTML apa adanya. Heading H2 &amp; H3 otomatis dijadikan Daftar Isi.</p>
            </div>
            <!-- Quick Tag Buttons -->
            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                <button type="button" @click="insertHtmlTag('h2')" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-mono font-bold text-slate-700">&lt;h2&gt;</button>
                <button type="button" @click="insertHtmlTag('h3')" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-mono font-bold text-slate-700">&lt;h3&gt;</button>
                <button type="button" @click="insertHtmlTag('p')" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-mono text-slate-700">&lt;p&gt;</button>
                <button type="button" @click="insertHtmlTag('strong')" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700">&lt;b&gt;</button>
                <button type="button" @click="insertHtmlTag('ul')" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-mono text-slate-700">&lt;ul&gt;</button>
                <button type="button" @click="insertHtmlTag('a')" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-mono text-slate-700">&lt;a&gt;</button>
                <button type="button" @click="insertHtmlTag('table')" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-mono text-slate-700">&lt;table&gt;</button>
            </div>
        </div>

        <textarea id="isi-textarea" name="isi" rows="22" required placeholder="Tuliskan struktur isi halaman HTML di sini..." class="w-full text-xs font-mono leading-relaxed rounded-2xl border-slate-300 focus:border-brand-500 focus:ring-brand-500 p-4">{{ old('isi', $content->isi ?? '') }}</textarea>

        <div class="flex items-center gap-3 pt-2">
            <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                <input type="checkbox" name="tampilkan_daftar_isi" value="1" {{ old('tampilkan_daftar_isi', $content->tampilkan_daftar_isi ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                <span>Tampilkan Daftar Isi Otomatis dari H2/H3 di Website</span>
            </label>
        </div>
    </div>

    <!-- Section 3: FITUR GALERI TERKAIT BUKTI PENGERJAAN -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-base font-bold text-slate-900">Galeri Bukti Hasil Pengerjaan (Portofolio)</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200">Tampil Otomatis</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Tautkan tangkapan layar bukti nyata (GMV penjualan, orderan, ranking SEO, foto proyek) untuk halaman ini.</p>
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
                <p class="text-xs font-semibold text-slate-600">Belum ada foto bukti yang dicantumkan untuk halaman ini.</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Klik <strong>"+ Pilih dari Galeri"</strong> untuk memilih foto atau unggah langsung screenshot bukti.</p>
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
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Path / Lokasi Gambar</label>
                            <input type="text" :name="'gallery[' + index + '][image]'" x-model="item.image" placeholder="img/gallery/nama-foto.jpg" class="w-full text-xs font-mono rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                            <div class="mt-1">
                                <input type="file" :name="'gallery_files[' + index + '][image]'" accept="image/*" class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-0.5 file:px-2 file:rounded file:border-0 file:text-[10px] file:bg-slate-200 file:text-slate-700">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Alt Text Gambar (SEO)</label>
                            <input type="text" :name="'gallery[' + index + '][alt]'" x-model="item.alt" placeholder="Contoh: Portofolio website perusahaan Azolatekno" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Keterangan / Caption Bukti</label>
                            <input type="text" :name="'gallery[' + index + '][caption]'" x-model="item.caption" placeholder="Contoh: GMV Rp 57 Juta dalam 1 Minggu Tanpa Iklan" class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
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

    <!-- Section 4: Tanya Jawab (FAQ) Otomatis Schema JSON-LD -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Tanya Jawab (FAQ) &amp; Schema Markup</h3>
                <p class="text-xs text-slate-500">FAQ yang ditambahkan di sini otomatis menghasilkan Schema.org FAQPage untuk Google Rich Snippet.</p>
            </div>
            <button type="button" @click="addFaq()" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ Tambah Pertanyaan</span>
            </button>
        </div>

        <template x-if="faqs.length === 0">
            <div class="py-8 text-center text-slate-400 text-xs border border-dashed border-slate-200 rounded-2xl">
                Belum ada pertanyaan FAQ. Klik "+ Tambah Pertanyaan" jika ingin menambahkan.
            </div>
        </template>

        <div class="space-y-4" x-show="faqs.length > 0">
            <template x-for="(faq, index) in faqs" :key="index">
                <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/60 space-y-3 relative">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-700" x-text="'Pertanyaan #' + (index + 1)"></span>
                        <button type="button" @click="removeFaq(index)" class="text-slate-400 hover:text-red-600 text-xs font-semibold">Hapus</button>
                    </div>
                    <div>
                        <input type="text" :name="'faq[' + index + '][pertanyaan]'" x-model="faq.pertanyaan" placeholder="Pertanyaan: Berapa lama pembuatan website?" class="w-full text-xs font-semibold rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                    </div>
                    <div>
                        <textarea :name="'faq[' + index + '][jawaban]'" x-model="faq.jawaban" rows="2" placeholder="Jawaban: Pembuatan memakan waktu sekitar 3-7 hari kerja..." class="w-full text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500"></textarea>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Section 5: Pengaturan Kategori Internal -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <label class="block text-xs font-bold text-slate-800 mb-1.5">Kategori Konten</label>
        <input type="text" name="kategori_konten" value="{{ old('kategori_konten', $content->kategori_konten ?? 'Jasa Digital') }}" placeholder="Jasa Digital / Promo" class="w-full max-w-xs text-xs rounded-xl border-slate-300 focus:border-brand-500 focus:ring-brand-500">
        <p class="text-[11px] text-slate-400 mt-1">Isi "promo" untuk template promo.</p>
    </div>

    <!-- Submit Bottom Bar -->
    <div class="flex items-center justify-between pt-4">
        <a href="{{ route('admin.custom-content.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
            &larr; Kembali ke Daftar
        </a>

        <div class="flex items-center gap-3">
            @if ($isEdit)
                <a href="{{ url('/' . $content->slug_content) }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5">
                    <span>Lihat Halaman Live</span>
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            @endif
            <button type="submit" class="px-7 py-3 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-lg shadow-brand-600/30 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ $isEdit ? 'Simpan Perubahan Halaman' : 'Terbitkan Halaman SEO' }}</span>
            </button>
        </div>
    </div>

</div>
