{{-- Insight unggulan beranda. Semua angka berasal dari data yang bisa diverifikasi (config/case-studies, config/tools). --}}
@php
    $caseStudies = config('case-studies', []);
    $caseTotal = count($caseStudies);
    $organic = count(array_filter($caseStudies, fn ($c) => preg_match('/halaman (pertama|satu|1)/i', implode(' ', $c['results'] ?? [])) === 1));
    $toolCount = count(config('tools.items', []));

    $insights = [
        [
            'figure' => $organic . ' dari ' . $caseTotal,
            'label' => 'website klien di halaman 1 Google',
            'desc' => 'Tampil secara organik untuk kata kunci bisnisnya, tanpa iklan berbayar. Setiap hasil punya studi kasus yang bisa dibuka.',
            'href' => url('/klien-kami'),
            'cta' => 'Lihat studi kasus',
        ],
        [
            'figure' => '3 hari',
            'label' => 'landing page dan company profile',
            'desc' => 'Website toko online selesai dalam 14 hari. Jadwal pastinya disampaikan sebelum pengerjaan dimulai.',
            'href' => url('/layanan/jasa-pembuatan-website'),
            'cta' => 'Lihat alur kerja',
        ],
        [
            'figure' => '1 tahun',
            'label' => 'dukungan perbaikan error',
            'desc' => 'Revisi sampai sesuai dan garansi 3 bulan, jadi Anda tidak ditinggal setelah website tayang.',
            'href' => url('/pricelist'),
            'cta' => 'Lihat daftar harga',
        ],
        [
            'figure' => (floor($toolCount / 10) * 10) . '+',
            'label' => 'tools gratis untuk bisnis',
            'desc' => 'Struk, HPP, invoice, cek kecepatan website, hingga audit kesiapan AI. Bisa dipakai tanpa mendaftar.',
            'href' => url('/tools'),
            'cta' => 'Coba tools gratis',
        ],
        [
            'figure' => '2018',
            'label' => 'berdiri di Karanganyar, Solo Raya',
            'desc' => 'Melayani klien dari Jakarta, Solo Raya, dan Palembang, serta kota lain secara online.',
            'href' => url('/about-us'),
            'cta' => 'Tentang kami',
        ],
    ];
@endphp

<section class="container-app py-20 sm:py-24" aria-labelledby="insight-unggulan">
    <div class="reveal mx-auto max-w-2xl text-center">
        <span class="eyebrow">Insight Unggulan</span>
        <h2 id="insight-unggulan" class="mt-4 text-3xl sm:text-4xl">Hasil Nyata dari Pengalaman Sejak 2018</h2>
        <p class="mt-4 text-ink-500">Angka-angka berikut bisa Anda cek sendiri lewat studi kasus, daftar harga, dan tools yang kami sediakan.</p>
    </div>

    <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($insights as $i => $item)
            <a href="{{ $item['href'] }}" class="reveal card group flex flex-col p-6" style="transition-delay: {{ $i * 80 }}ms">
                <p class="font-display text-3xl font-semibold text-brand-700">{{ $item['figure'] }}</p>
                <p class="mt-1 text-sm font-semibold text-ink-900">{{ $item['label'] }}</p>
                <p class="mt-3 flex-1 text-sm leading-relaxed text-ink-500">{{ $item['desc'] }}</p>
                <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">
                    {{ $item['cta'] }}
                    <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="none"><path d="M5 10h10M11 5l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            </a>
        @endforeach
    </div>
</section>
