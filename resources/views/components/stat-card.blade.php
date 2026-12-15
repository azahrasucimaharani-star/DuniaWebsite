@props(['value', 'label'])
<div {{ $attributes->class(['stat-card']) }}>
    <strong data-counter="{{ $value }}">{{ $value }}</strong>
    <span>{{ $label }}</span>
</div>
