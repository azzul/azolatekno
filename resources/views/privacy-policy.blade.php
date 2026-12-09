@extends('layouts.app')

@push('json-ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Beranda", "item": "{{ url('/') }}" },
    { "@type": "ListItem", "position": 2, "name": "Kebijakan Privasi", "item": "{{ url()->current() }}" }
  ]
}
</script>
@endpush

@section('content')
<section class="container-app pb-20 pt-40 sm:pt-48">
    <div class="mx-auto max-w-2xl">
        <span class="eyebrow">Informasi</span>
        <h1 class="mt-4 text-3xl sm:text-4xl">Kebijakan Privasi & Cookie</h1>
        <p class="mt-2 text-sm text-ink-500">Terakhir diperbarui: 04 Agustus 2025</p>

        <div class="mt-6 text-sm leading-relaxed text-ink-600">
            <h2 class="mt-8 text-lg text-ink-900">Pendahuluan</h2>
        <p class="mt-2">Selamat datang di azolatekno.com. Kami berkomitmen untuk melindungi privasi Anda dan memastikan bahwa informasi pribadi yang Anda berikan kepada kami akan digunakan dengan cara yang sesuai.</p>

        <h2 class="mt-8 text-lg text-ink-900">Informasi yang Kami Kumpulkan</h2>
        <p class="mt-2">Kami mengumpulkan informasi berikut:</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li>Informasi pribadi seperti nama, email, dan nomor telepon saat Anda mendaftar atau berinteraksi dengan kami.</li>
            <li>Data transaksi saat Anda membeli produk dari kami.</li>
            <li>Data cookie dan penggunaan untuk meningkatkan pengalaman pengguna.</li>
        </ul>

        <h2 class="mt-8 text-lg text-ink-900">Penggunaan Informasi</h2>
        <p class="mt-2">Informasi yang kami kumpulkan digunakan untuk:</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li>Memproses transaksi Anda.</li>
            <li>Meningkatkan layanan kami.</li>
            <li>Memberikan informasi dan promosi terkait produk kami.</li>
        </ul>

        <h2 class="mt-8 text-lg text-ink-900">Cookie</h2>
        <p class="mt-2">Website kami menggunakan cookie untuk meningkatkan pengalaman pengguna. Cookie adalah file kecil yang disimpan di perangkat Anda.</p>
        <p class="mt-2">Anda dapat mengatur browser Anda untuk menolak cookie, tetapi hal ini dapat memengaruhi kemampuan Anda untuk menggunakan fitur tertentu di situs kami.</p>

        <h2 class="mt-8 text-lg text-ink-900">Keamanan</h2>
        <p class="mt-2">Kami berusaha untuk melindungi informasi pribadi Anda. Namun, tidak ada metode transmisi melalui internet atau metode penyimpanan elektronik yang 100% aman.</p>

        <h2 class="mt-8 text-lg text-ink-900">Perubahan Kebijakan</h2>
        <p class="mt-2">Kami dapat memperbarui kebijakan ini dari waktu ke waktu. Kami akan memberi tahu Anda tentang perubahan dengan memposting kebijakan baru di halaman ini.</p>

        <h2 class="mt-8 text-lg text-ink-900">Hubungi Kami</h2>
        <p class="mt-2">Jika Anda memiliki pertanyaan tentang kebijakan ini, silakan hubungi kami di info@azolatekno.com.</p>
        </div>
    </div>
</section>
@endsection
