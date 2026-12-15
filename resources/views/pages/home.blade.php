@php($home = config('content.home'))
<x-site-layout
    title="Jasa Pembuatan Website Profesional Indonesia | SELI"
    :description="$home['hero']['description']"
>
    <x-slot:head>
        <script type="application/ld+json">{!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('content.company.name'),
            'url' => route('home'),
            'email' => config('content.company.email'),
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => config('content.company.address')],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script type="application/ld+json">{!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($item) => [
                '@type' => 'Question',
                'name' => $item['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
            ], $home['faq']['items']),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    </x-slot:head>

    <div class="home-page-effects" aria-hidden="true">
        <div class="home-page-effects__stage">
            <div class="home-hero__mesh home-hero__mesh--left"></div>
            <div class="home-hero__mesh home-hero__mesh--right"></div>
            @foreach (['left', 'right'] as $side)
                <svg class="home-curtain home-curtain--{{ $side }}" viewBox="0 0 300 1000" preserveAspectRatio="none">
                    @foreach ([8,18,28,38,48,59,69,79,89,99,110,120,130,140,150,161,171,181,191,201,212,222,232,242,252,263,273,283] as $line)
                        <path d="M {{ $line }} -30 C {{ $line + 38 }} 210, {{ $line - 24 }} 620, {{ $line + 18 }} 1030" vector-effect="non-scaling-stroke" />
                    @endforeach
                </svg>
            @endforeach
        </div>
    </div>

    <section class="home-hero" aria-labelledby="hero-title" data-home-hero data-curtain-scene>
        <div class="home-hero__content">
            <p class="home-hero__badge">Rating 5,0, 50+ proyek selesai</p>
            <h1 id="hero-title">
                <span>Jasa Pembuatan</span>
                <span>Website Profesional</span>
                <span><em>di Indonesia</em></span>
            </h1>
            <p class="home-hero__description">{{ $home['hero']['description'] }}</p>
            <div class="home-hero__actions">
                <div class="home-hero__primary-wrap">
                    <a class="home-hero__primary" href="{{ route('whatsapp') }}"><span>Konsultasi Gratis</span></a>
                    <span class="home-hero__particles" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></span>
                </div>
                <a class="home-hero__text-link" href="{{ route('services') }}">Lihat Layanan</a>
            </div>
            <div class="home-hero__stats" aria-label="Statistik SELI">
                @foreach ($home['hero']['stats'] as $stat)
                    <x-stat-card :value="$stat['value']" :label="$stat['label']" />
                @endforeach
            </div>
            <ul class="home-hero__chips" aria-label="Bidang keahlian">
                @foreach ($home['hero']['chips'] as $chip)<li>{{ $chip }}</li>@endforeach
            </ul>
        </div>
    </section>

    <section class="services-section section-shell" id="services" aria-labelledby="services-title">
        <x-section-heading :eyebrow="$home['services']['eyebrow']" :title="$home['services']['title']" :description="$home['services']['description']" align="center" heading-id="services-title" class="reveal" />
        <x-carousel3-d :services="config('content.services')" />
    </section>

    <section class="advantages-section section-shell" aria-labelledby="advantages-title">
        <div class="ambient-glow ambient-glow--green" aria-hidden="true"></div>
        <x-section-heading :eyebrow="$home['advantages']['eyebrow']" :title="$home['advantages']['title']" heading-id="advantages-title" class="reveal" />
        <div class="feature-grid">
            @foreach ($home['advantages']['items'] as $item)
                <x-feature-card :number="$loop->iteration" :title="$item['title']" :description="$item['description']" :icon="$item['icon']" />
            @endforeach
        </div>
    </section>

    <section class="process-section section-shell" id="process" aria-labelledby="process-title">
        <x-section-heading :eyebrow="$home['process']['eyebrow']" :title="$home['process']['title']" align="center" heading-id="process-title" class="reveal" />
        <ol class="process-timeline" data-timeline>
            @foreach ($home['process']['items'] as $item)
                <x-step-card :number="$loop->iteration" :title="$item['title']" :description="$item['description']" />
            @endforeach
        </ol>
    </section>

    <section class="faq-section section-shell" id="faq" aria-labelledby="faq-title">
        <div class="faq-intro reveal">
            <x-section-heading :eyebrow="$home['faq']['eyebrow']" :title="$home['faq']['title']" :description="$home['faq']['description']" heading-id="faq-title" />
            <x-pill-button :href="route('contact')" variant="glass">Tanya Lebih Lanjut</x-pill-button>
        </div>
        <x-faq-accordion :items="$home['faq']['items']" />
    </section>

    <x-cta-section />
</x-site-layout>
