@extends('layouts.app')

@push('json-ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Beranda", "item": "{{ url('/') }}" },
    { "@type": "ListItem", "position": 2, "name": "Syarat dan Ketentuan", "item": "{{ url()->current() }}" }
  ]
}
</script>
@endpush

@section('content')
<section class="container-app pb-20 pt-40 sm:pt-48">
    <div class="mx-auto max-w-2xl">
        <span class="eyebrow">Informasi</span>
        <h1 class="mt-4 text-3xl sm:text-4xl">Syarat dan Ketentuan Layanan Azolatekno</h1>
        <p class="mt-2 text-sm text-ink-500">Terakhir diperbarui: 15 Agustus 2025</p>

        <div class="mt-6 text-sm leading-relaxed text-ink-600">
            <h2 class="mt-8 text-lg text-ink-900">Pendahuluan</h2>
        <p class="mt-2">Selamat datang di <strong>azolatekno.com</strong>. Dengan mengakses atau menggunakan layanan kami, termasuk jasa pembuatan website, optimasi SEO Google & AI, integrasi AI, dan kursus AI, Anda setuju untuk terikat oleh syarat dan ketentuan berikut.</p>

        <h2 class="mt-8 text-lg text-ink-900">Definisi</h2>
        <p class="mt-2">Dalam dokumen ini, istilah berikut memiliki arti sebagai berikut:</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li><strong>Layanan:</strong> Seluruh produk dan jasa digital yang disediakan Azolatekno, termasuk website, aplikasi, SEO, integrasi AI, dan pelatihan AI.</li>
            <li><strong>Pengguna:</strong> Setiap individu atau entitas yang mengakses dan/atau menggunakan layanan Azolatekno.</li>
            <li><strong>Konten:</strong> Seluruh teks, gambar, video, kode, dan materi lain yang terdapat di situs dan/atau dikembangkan dalam proyek klien.</li>
        </ul>

        <h2 class="mt-8 text-lg text-ink-900">Penggunaan Layanan</h2>
        <p class="mt-2">Pengguna setuju untuk menggunakan layanan kami hanya untuk tujuan yang sah sesuai hukum yang berlaku. Dilarang untuk:</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li>Menggunakan layanan untuk aktivitas ilegal, termasuk penipuan dan distribusi konten berbahaya.</li>
            <li>Menyalin, memodifikasi, atau menyebarkan kode, desain, dan materi proyek tanpa persetujuan tertulis dari Azolatekno.</li>
            <li>Menggunakan integrasi AI untuk tujuan yang melanggar privasi, hak cipta, atau etika teknologi.</li>
        </ul>

        <h2 class="mt-8 text-lg text-ink-900">Hak Kekayaan Intelektual</h2>
        <p class="mt-2">Seluruh konten di <strong>azolatekno.com</strong> dilindungi oleh hak cipta. Hak atas desain, kode, dan materi yang dikembangkan untuk klien akan mengikuti perjanjian proyek masing-masing. Kecuali disepakati lain, Azolatekno berhak menampilkan karya sebagai portofolio.</p>

        <h2 class="mt-8 text-lg text-ink-900">Ketentuan Pembayaran</h2>
        <p class="mt-2">Pembayaran dilakukan sesuai invoice yang berlaku untuk setiap layanan. Proyek akan dimulai setelah pembayaran uang muka (DP) diterima. Sisa pembayaran wajib dilunasi sesuai jadwal yang disepakati.</p>

        <h2 class="mt-8 text-lg text-ink-900">Perubahan dan Pembatalan Layanan</h2>
        <p class="mt-2">Perubahan pada proyek harus disetujui kedua belah pihak dan dapat dikenakan biaya tambahan. Pembatalan proyek oleh klien dapat mengakibatkan hangusnya DP sesuai ketentuan yang berlaku.</p>

        <h2 class="mt-8 text-lg text-ink-900">Perubahan Syarat dan Ketentuan</h2>
        <p class="mt-2">Azolatekno berhak memperbarui syarat dan ketentuan ini sewaktu-waktu. Perubahan berlaku segera setelah dipublikasikan di situs resmi.</p>

        <h2 class="mt-8 text-lg text-ink-900">Kontak</h2>
        <p class="mt-2">Untuk pertanyaan atau klarifikasi terkait syarat dan ketentuan ini, silakan hubungi kami melalui email <a href="mailto:info@azolatekno.com" class="font-medium text-brand-700 underline">info@azolatekno.com</a> atau formulir kontak di website.</p>
        </div>
    </div>
</section>
@endsection
