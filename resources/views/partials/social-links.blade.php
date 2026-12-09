{{-- Tautan akun resmi. Data dari config/site.php ('social'). Variabel opsional: $variant ('footer' | 'card'), $withLabel (bool). --}}
@php
    $variant = $variant ?? 'footer';
    $withLabel = $withLabel ?? false;
    $itemClass = $variant === 'card'
        ? 'inline-flex items-center gap-2 rounded-full border border-ink-100 bg-white px-4 py-2 text-sm font-medium text-ink-700 transition-colors hover:border-brand-300 hover:text-brand-700'
        : 'inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-ink-200 ring-1 ring-white/15 transition-colors hover:bg-brand-600 hover:text-white';
@endphp
<ul class="flex flex-wrap items-center gap-2.5" aria-label="Media sosial Azolatekno">
    @foreach (config('site.social', []) as $account)
        <li>
            <a href="{{ $account['url'] }}"
               target="_blank"
               rel="me noopener noreferrer"
               class="{{ $itemClass }}"
               aria-label="Azolatekno di {{ $account['label'] }}"
               title="{{ $account['label'] }}: {{ $account['handle'] }}">
                <x-social-icon :name="$account['key']" class="h-[18px] w-[18px]" />
                @if ($withLabel)
                    <span>{{ $account['label'] }}</span>
                @endif
            </a>
        </li>
    @endforeach
</ul>
