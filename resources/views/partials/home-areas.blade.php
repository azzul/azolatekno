{{-- Area layanan: jujur soal basis di Karanganyar, tetap melayani seluruh Indonesia secara online. --}}
@php
    $solo = [
        ['Solo', '/jasa-pembuatan-web-solo'],
        ['Karanganyar', '/jasa-pembuatan-web-solo'],
        ['Sukoharjo', '/jasa-pembuatan-web-solo'],
        ['Wonogiri', '/jasa-pembuatan-web-solo'],
        ['Sragen', '/jasa-pembuatan-web-solo'],
        ['Boyolali', '/jasa-pembuatan-web-solo'],
        ['Klaten', '/jasa-pembuatan-web-solo'],
    ];
    $nasional = ['Jakarta', 'Bandung', 'Semarang', 'Yogyakarta', 'Surabaya', 'Malang', 'Palembang', 'Medan', 'Makassar', 'Denpasar'];
@endphp

<section class="container-app py-20 sm:py-24" aria-labelledby="area-layanan">
    <div class="reveal mx-auto max-w-2xl text-center">
        <span class="eyebrow">Area Layanan</span>
        <h2 id="area-layanan" class="mt-4 text-3xl sm:text-4xl">Berbasis di Solo Raya, Melayani Bisnis di Seluruh Indonesia</h2>
        <p class="mt-4 text-ink-500">
            Kantor kami berada di Jaten, Karanganyar. Konsultasi dan pengerjaan dilakukan online, jadi bisnis di kota mana pun bisa kami layani, dari Jakarta sampai Palembang.
        </p>
    </div>

    <div class="mt-12 grid gap-6 lg:grid-cols-2">
        <div class="reveal card p-8">
            <h3 class="text-lg">Jasa pembuatan website di Solo Raya</h3>
            <p class="mt-2 text-sm text-ink-500">Halaman khusus untuk bisnis di wilayah sekitar kantor kami:</p>
            <ul class="mt-4 flex flex-wrap gap-2">
                @foreach ($solo as [$city, $path])
                    <li><a href="{{ url($path) }}" class="inline-flex rounded-full bg-brand-50 px-4 py-2 text-sm font-medium text-brand-700 transition-colors hover:bg-brand-600 hover:text-white">{{ $city }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="reveal card p-8" style="transition-delay: 100ms">
            <h3 class="text-lg">Layanan online untuk seluruh Indonesia</h3>
            <p class="mt-2 text-sm text-ink-500">
                Klien kami berasal dari Jakarta, Solo Raya, dan Palembang. Kami juga melayani bisnis di
                {{ implode(', ', $nasional) }}, serta kota lain di Indonesia.
            </p>
            <a href="{{ $waHref }}" target="_blank" rel="noopener" class="btn-primary mt-6">Konsultasi dari Kota Mana Pun</a>
        </div>
    </div>
</section>

