{{-- Params: $toolName, $heroTitle, $heroSubtitle, $badge (optional) --}}
<section class="relative overflow-hidden bg-ink-950 pb-16 pt-32 sm:pb-20 sm:pt-40">
    <div class="pointer-events-none absolute inset-0 bg-brand-gradient opacity-[0.85]"></div>
    <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:26px 26px;"></div>
    <div class="container-app relative">
        <nav class="text-sm text-white/70">
            <a href="{{ url('/') }}" class="hover:text-white">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ url('/tools') }}" class="hover:text-white">Tools</a>
            <span class="mx-2">/</span>
            <span class="text-white">{{ $toolName }}</span>
        </nav>
        <div class="mx-auto mt-6 max-w-2xl text-center">
            <span class="eyebrow bg-white/10 text-white ring-1 ring-white/25">{{ $badge ?? 'Gratis, Tanpa Login' }}</span>
            <h1 class="mt-5 text-3xl font-semibold text-white sm:text-4xl">{{ $heroTitle }}</h1>
            <p class="mx-auto mt-4 max-w-xl text-white/80">{{ $heroSubtitle }}</p>
        </div>
    </div>
</section>
