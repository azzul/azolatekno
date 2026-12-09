@extends('layouts.app')

@php
    $priceFaqs = [
        ['q' => 'Berapa harga paling murah untuk membuat website di Azolatekno?', 'a' => 'Paket termurah kami mulai dari Rp500.000 untuk website dasar. Harga akan disesuaikan dengan kompleksitas fitur yang Anda butuhkan.'],
        ['q' => 'Apakah harga sudah termasuk domain dan hosting?', 'a' => 'Tergantung paket. Paket Web + Hosting + SEO sudah termasuk domain gratis 1 tahun dan hosting. Untuk paket dasar, domain dan hosting bisa ditambahkan terpisah.'],
        ['q' => 'Apakah ada biaya tambahan setelah website selesai?', 'a' => 'Biaya rutin biasanya hanya perpanjangan domain dan hosting tahunan. Kami selalu transparan soal biaya sejak awal konsultasi, tidak ada biaya tersembunyi.'],
        ['q' => 'Apakah bisa cicil pembayaran?', 'a' => 'Untuk skema pembayaran, silakan konsultasikan langsung dengan tim kami sesuai kebutuhan dan skala project Anda.'],
    ];
@endphp
@push('json-ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Beranda", "item": "{{ url('/') }}" },
    { "@type": "ListItem", "position": 2, "name": "Daftar Harga", "item": "{{ url('/pricelist') }}" }
  ]
}
</script>
@endpush

@push('json-ld')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $priceFaqs),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')

<section class="relative overflow-hidden bg-ink-950 pb-24 pt-36 sm:pb-28 sm:pt-44">
    <div class="pointer-events-none absolute inset-0 bg-brand-gradient opacity-[0.85]"></div>
    <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:26px 26px;"></div>

    <div class="container-app relative">
        <nav class="text-sm text-white/70">
            <a href="{{ url('/') }}" class="hover:text-white">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-white">Daftar Harga</span>
        </nav>

        <div class="mx-auto mt-6 max-w-2xl text-center">
            <span class="eyebrow bg-white/10 text-white ring-1 ring-white/25">Daftar Harga</span>
            <h1 class="mt-5 text-4xl font-semibold text-white sm:text-5xl">Daftar Harga Jasa Pembuatan Website &amp; SEO</h1>
            @if (!empty($meta->description))
                <p class="mx-auto mt-5 max-w-xl text-white/80">{{ $meta->description }}</p>
            @endif
            <a href="{{ route('pricelist.pdf') }}" target="_blank" rel="nofollow" class="btn-ghost-light mt-8">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none"><path d="M10 3v10m0 0l-4-4m4 4l4-4M4 16h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Download Pricelist PDF
            </a>
        </div>
    </div>
</section>

<section class="container-app py-20 sm:py-24">
    <div class="reveal overflow-hidden rounded-3xl border border-ink-100 shadow-soft">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-ink-50">
                    <tr class="text-xs font-semibold uppercase tracking-wider text-ink-500">
                        <th class="px-6 py-4">Layanan</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @foreach ($prices as $price)
                        <tr class="hover:bg-ink-50/60">
                            <td class="flex items-center gap-3 px-6 py-4">
                                @if ($price->produk)
                                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl">
                                        <x-product-image :product="$price->produk" class="h-full w-full object-cover" />
                                    </div>
                                @endif
                                <span class="font-medium text-ink-900">{{ $price->produk->nama_produk ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-brand-700">Rp {{ number_format($price->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-ink-500">{{ $price->produk->short_desc ?? '-' }}</td>
                            <td class="px-6 py-4 text-right">
                                @if ($price->produk)
                                    <a href="{{ url('/layanan/' . $price->produk->slug_produk) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-800">
                                        Detail
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none"><path d="M5 10h10M11 5l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <p class="reveal mt-4 text-center text-xs text-ink-400">* Klik tombol download di atas untuk mengunduh pricelist dalam format PDF.</p>
</section>

<section class="container-app pb-20 sm:pb-24">
    <div class="mx-auto max-w-3xl text-sm leading-relaxed text-ink-600">
        <h2 class="text-2xl text-ink-900">Berapa biaya pembuatan website?</h2>
        <p class="mt-3">Biaya pembuatan website tergantung kompleksitas fitur, mulai dari sekitar Rp500.000 untuk landing page sederhana hingga puluhan juta rupiah untuk toko online atau aplikasi bisnis custom. Paket Web + Hosting + SEO kami mulai dari Rp2.100.000, sudah termasuk domain gratis 1 tahun, hosting, dan optimasi SEO dasar.</p>

        <h2 class="mt-10 text-xl text-ink-900">Faktor yang mempengaruhi harga</h2>
        <ul class="mt-3 list-disc space-y-2 pl-5">
            <li><strong>Jenis website:</strong> landing page, company profile, toko online, atau sistem custom punya tingkat kerumitan berbeda.</li>
            <li><strong>Desain:</strong> template siap pakai lebih terjangkau dibanding desain custom dari nol.</li>
            <li><strong>Fitur:</strong> sistem booking, integrasi pembayaran, atau multi-bahasa menambah kompleksitas dan biaya.</li>
            <li><strong>Domain dan hosting:</strong> sebagian paket sudah termasuk, sebagian dijual terpisah.</li>
            <li><strong>SEO dasar:</strong> apakah struktur SEO disiapkan sejak awal atau perlu layanan tambahan.</li>
        </ul>

        <h2 class="mt-10 text-xl text-ink-900">Kenapa harga murah belum tentu hemat?</h2>
        <p class="mt-3">Website murah tanpa struktur SEO yang benar sering harus dibangun ulang dalam 1 sampai 2 tahun karena tidak bisa berkembang mengikuti kebutuhan bisnis. Website yang dibangun dengan struktur teknis yang benar sejak awal lebih hemat dalam jangka panjang, karena Anda tidak membayar dua kali untuk pekerjaan yang sama. Lihat <a href="{{ url('/testimonial') }}" class="font-medium text-brand-700 underline">testimoni klien</a> dan <a href="{{ url('/layanan/jasa-pembuatan-website') }}" class="font-medium text-brand-700 underline">detail layanan pembuatan website</a>.</p>

        <h2 class="mt-10 text-xl text-ink-900">Pertanyaan seputar harga jasa pembuatan website</h2>
        <div class="mt-4 divide-y divide-ink-100 rounded-2xl border border-ink-100 bg-white">
            @foreach ($priceFaqs as $faq)
                <details class="group px-5 py-4">
                    <summary class="cursor-pointer list-none font-semibold text-ink-900">{{ $faq['q'] }}</summary>
                    <p class="mt-2">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

@endsection
