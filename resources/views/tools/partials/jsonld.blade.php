{{-- Params: $toolName, $toolSlug, $faqs (array of ['q' => ..., 'a' => ...]) --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Beranda", "item": "{{ url('/') }}" },
    { "@type": "ListItem", "position": 2, "name": "Tools", "item": "{{ url('/tools') }}" },
    { "@type": "ListItem", "position": 3, "name": "{{ $toolName }}", "item": "{{ url('/tools/' . $toolSlug) }}" }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "{{ $toolName }}",
  "url": "{{ url('/tools/' . $toolSlug) }}",
  "applicationCategory": "BusinessApplication",
  "operatingSystem": "Web",
  "offers": { "@type": "Offer", "price": "0", "priceCurrency": "IDR" },
  "publisher": { "@type": "Organization", "name": "Azolatekno", "url": "https://azolatekno.com", "sameAs": {!! json_encode(config('site.same_as'), JSON_UNESCAPED_SLASHES) !!} }
}
</script>
@if (!empty($faqs))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    @foreach ($faqs as $faq)
    { "@type": "Question", "name": @json($faq['q']), "acceptedAnswer": { "@type": "Answer", "text": @json($faq['a']) } }@if(!$loop->last),@endif
    @endforeach
  ]
}
</script>
@endif
