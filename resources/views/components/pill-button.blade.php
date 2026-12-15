@props(['href', 'variant' => 'primary'])
<a href="{{ $href }}" {{ $attributes->class(['pill-button', 'pill-button--primary' => $variant === 'primary', 'pill-button--glass' => $variant === 'glass']) }}>
    <span>{{ $slot }}</span>
</a>
