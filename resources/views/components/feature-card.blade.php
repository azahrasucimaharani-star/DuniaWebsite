@props(['number', 'title', 'description', 'icon' => 'spark'])
<x-glass-card class="feature-card reveal">
    <div class="feature-card__top">
        <span class="feature-card__number">{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
        <span class="icon-orbit" aria-hidden="true">
            @if ($icon === 'bolt')
                <svg viewBox="0 0 24 24"><path d="m13 2-9 12h8l-1 8 9-12h-8z"/></svg>
            @elseif ($icon === 'code')
                <svg viewBox="0 0 24 24"><path d="m8 9-3 3 3 3m8-6 3 3-3 3m-2-10-4 14"/></svg>
            @elseif ($icon === 'headset')
                <svg viewBox="0 0 24 24"><path d="M4 14v-2a8 8 0 0 1 16 0v2M4 14h3v6H5a1 1 0 0 1-1-1zm16 0h-3v6h2a1 1 0 0 0 1-1z"/></svg>
            @else
                <svg viewBox="0 0 24 24"><path d="M7 3h10a2 2 0 0 1 2 2v16l-3-2-4 2-4-2-3 2V5a2 2 0 0 1 2-2zm2 5h6m-6 4h6"/></svg>
            @endif
        </span>
    </div>
    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>
</x-glass-card>
