<x-site-layout title="Layanan Software House | SELI" description="Layanan web programming dan software development yang dirancang sesuai kebutuhan bisnis Anda.">
    <x-page-hero eyebrow="Layanan SELI">
        <x-slot:title>Dari website hingga sistem <span>enterprise.</span></x-slot:title>
        <x-slot:description>Pilih fondasi digital yang sesuai tahap bisnis Anda. Seluruh layanan dapat disesuaikan, diintegrasikan, dan dikembangkan bertahap.</x-slot:description>
    </x-page-hero>

    <section class="section-shell service-catalog" id="section-webprog" aria-labelledby="web-title">
        <x-section-heading eyebrow="01 / Web Programming" title="Website yang bekerja untuk bisnis" description="Cepat, responsif, mudah dikelola, dan dibangun dengan struktur yang sehat." heading-id="web-title" />
        <div class="catalog-grid">
            @foreach ($services as $slug => $service)
                @if ($service['category'] === 'Web Programming')
                    <x-glass-card class="catalog-card reveal">
                        <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $service['title'] }}</h3>
                        <p>{{ $service['summary'] }}</p>
                        <a href="{{ route('services.show', $slug) }}">Lihat layanan</a>
                    </x-glass-card>
                @endif
            @endforeach
        </div>
    </section>

    <section class="section-shell service-catalog" aria-labelledby="software-title">
        <x-section-heading eyebrow="02 / Software Development" title="Sistem custom tanpa kompromi proses" description="Solusi modular untuk mengotomatisasi pekerjaan, menghubungkan data, dan menumbuhkan kapasitas bisnis." heading-id="software-title" />
        <div class="catalog-grid catalog-grid--feature">
            @php($software = $services['software-development'])
            <x-glass-card class="catalog-card catalog-card--wide reveal">
                <span>01</span>
                <h3>{{ $software['title'] }}</h3>
                <p>{{ $software['summary'] }}</p>
                <ul>
                    @foreach ($software['features'] as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('services.show', 'software-development') }}">Lihat layanan</a>
            </x-glass-card>
        </div>
    </section>

    <x-cta-section />
</x-site-layout>
