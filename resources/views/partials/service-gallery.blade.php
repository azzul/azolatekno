@if (!empty($galleryItems) && is_array($galleryItems) && count($galleryItems) > 0)
    <section id="galeri-bukti" class="my-12 scroll-mt-28 border-t border-ink-100 pt-10">
        <span class="eyebrow">Dokumentasi &amp; Portofolio</span>
        <h2 class="mt-3 text-2xl font-bold text-ink-900 sm:text-3xl">Bukti Hasil Pengerjaan &amp; Portofolio</h2>
        <p class="mt-2 text-sm text-ink-600">{{ $subtitle ?? ('Dokumentasi hasil pengerjaan, dashboard performa, dan portofolio nyata proyek klien bersama Azolatekno.') }}</p>

        <div class="mt-8 grid gap-5 sm:grid-cols-2">
            @foreach ($galleryItems as $idx => $item)
                @php
                    $imgUrl = '';
                    if (!empty($item['image'])) {
                        $rawImg = ltrim($item['image'], '/');
                        if (str_starts_with($rawImg, 'http://') || str_starts_with($rawImg, 'https://')) {
                            $imgUrl = $rawImg;
                        } elseif (str_starts_with($rawImg, 'storage/')) {
                            $withoutStorage = substr($rawImg, 8);
                            $imgUrl = asset($withoutStorage);
                        } else {
                            $imgUrl = asset($rawImg);
                        }
                    }
                    $altText = !empty($item['alt'])
                        ? $item['alt']
                        : (!empty($item['caption'])
                            ? $item['caption']
                            : ('Bukti pengerjaan ' . ($contextName ?? 'Azolatekno') . ' - Foto ' . ($idx + 1)));
                @endphp
                @if ($imgUrl)
                    <div class="group overflow-hidden rounded-2xl border border-ink-100 bg-white shadow-soft transition duration-300 hover:shadow-md">
                        <button
                            type="button"
                            class="custom-gallery-btn block w-full overflow-hidden bg-ink-100 text-left cursor-zoom-in"
                            data-full="{{ $imgUrl }}"
                            data-caption="{{ $item['caption'] ?? '' }}"
                            aria-label="Lihat gambar ukuran penuh"
                        >
                            <img
                                src="{{ $imgUrl }}"
                                alt="{{ $altText }}"
                                loading="lazy"
                                class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-105"
                            >
                        </button>
                        @if (!empty($item['caption']))
                            <div class="p-4">
                                <p class="text-xs font-medium leading-relaxed text-ink-700 sm:text-sm">
                                    {{ $item['caption'] }}
                                </p>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </section>
@endif
