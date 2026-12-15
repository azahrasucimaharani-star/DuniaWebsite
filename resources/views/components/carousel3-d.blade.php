@props(['services'])
<div class="carousel" data-carousel tabindex="0" role="region" aria-roledescription="carousel" aria-label="Layanan SELI">
    <div class="carousel__stage">
        @foreach ($services as $slug => $service)
            <article class="carousel-card" data-carousel-card aria-label="{{ $loop->iteration }} dari {{ count($services) }}">
                <div class="carousel-card__visual" aria-hidden="true"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></div>
                <div class="carousel-card__body">
                    <div class="carousel-card__meta">
                        <span>{{ $service['category'] }}</span>
                        @if ($slug === 'web-programming')<strong>Populer</strong>@endif
                    </div>
                    <h3>{{ $service['title'] }}</h3>
                    <p>{{ $service['summary'] }}</p>
                    <a href="{{ route('services.show', $slug) }}">Selengkapnya</a>
                </div>
            </article>
        @endforeach
    </div>
    <div class="carousel__dock">
        <button type="button" data-carousel-prev aria-label="Layanan sebelumnya"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg></button>
        <div class="carousel__status"><span data-carousel-current>01</span><i></i><span>{{ str_pad(count($services), 2, '0', STR_PAD_LEFT) }}</span></div>
        <button type="button" data-carousel-next aria-label="Layanan berikutnya"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></button>
    </div>
    <p class="sr-only" aria-live="polite" data-carousel-announcer></p>
</div>
