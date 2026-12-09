{{-- Daftar isi (tautan jangkar). Dipakai halaman custom di versi mobile dan sidebar. --}}
<ul class="mt-3 space-y-2 text-sm">
    @foreach ($tocItems as $item)
        <li class="{{ $item['level'] === 3 ? 'pl-3' : '' }}"><a href="#{{ $item['id'] }}" class="text-ink-600 hover:text-brand-700">{{ clean_dashes($item['text']) }}</a></li>
    @endforeach
</ul>
