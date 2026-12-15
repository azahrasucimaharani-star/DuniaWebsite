@props(['number', 'title', 'description'])
<li class="step-card reveal">
    <span class="step-card__node">{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
    <div>
        <h3>{{ $title }}</h3>
        <p>{{ $description }}</p>
    </div>
</li>
