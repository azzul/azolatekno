{{-- Params: $faqs (array of ['q' => ..., 'a' => ...]) --}}
<section class="bg-ink-50/60 py-16 sm:py-20">
    <div class="container-app">
        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="eyebrow">FAQ</span>
            <h2 class="mt-4 text-3xl">Pertanyaan yang Sering Diajukan</h2>
        </div>
        <div class="faq-accordion reveal mx-auto mt-10 max-w-2xl">
            @foreach ($faqs as $faq)
            <div class="faq-item">
                <button class="faq-question">{{ $faq['q'] }}</button>
                <div class="faq-answer"><p>{{ $faq['a'] }}</p></div>
            </div>
            @endforeach
        </div>
    </div>
</section>
