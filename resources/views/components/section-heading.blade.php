@props(['eyebrow', 'title', 'description' => null, 'align' => 'left', 'headingId' => null])
<header {{ $attributes->class(['section-heading', 'section-heading--center' => $align === 'center']) }}>
    <x-badge>{{ $eyebrow }}</x-badge>
    <h2 @if($headingId) id="{{ $headingId }}" @endif>{{ $title }}</h2>
    @if ($description)
        <p>{{ $description }}</p>
    @endif
</header>
