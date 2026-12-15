@props([
    'eyebrow',
    'headingId' => 'page-title',
])

<section {{ $attributes->class(['page-hero', 'section-shell']) }} aria-labelledby="{{ $headingId }}">
    <div class="page-hero__grid reveal">
        <div>
            <x-badge>{{ $eyebrow }}</x-badge>
            <h1 id="{{ $headingId }}">{{ $title }}</h1>
        </div>
        <div class="page-hero__aside">
            <p>{{ $description }}</p>
            {{ $slot }}
        </div>
    </div>
</section>
