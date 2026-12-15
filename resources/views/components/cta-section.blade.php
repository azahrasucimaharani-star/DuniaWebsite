@props(['eyebrow' => 'Mari Mulai', 'title' => 'Siap Memulai Proyek Anda?', 'text' => 'Konsultasikan kebutuhan IT Anda sekarang, gratis dan tanpa kewajiban.'])
<section class="cta-section section-shell reveal" aria-labelledby="cta-title">
    <div class="cta-window">
        <div class="aurora aurora--cta" aria-hidden="true"></div>
        <div class="cta-window__content">
            <x-badge>{{ $eyebrow }}</x-badge>
            <h2 id="cta-title">{{ $title }}</h2>
            <p>{{ $text }}</p>
            <x-pill-button :href="route('whatsapp')">Hubungi Kami Sekarang</x-pill-button>
        </div>
    </div>
</section>
