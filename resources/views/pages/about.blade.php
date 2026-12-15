<x-site-layout title="Tentang Kami | SELI" description="Kenal lebih dekat dengan PT Semanggi Lentera Indonesia, visi, misi, dan cara kami membangun solusi digital.">
    <x-page-hero eyebrow="Software House · Yogyakarta" heading-id="about-hero-title">
        <x-slot:title>Kami membangun solusi digital untuk <span>bisnis Anda.</span></x-slot:title>
        <x-slot:description>{{ config('content.company.description') }}</x-slot:description>
        <div class="page-hero__actions">
            <x-pill-button :href="route('services')">Lihat Layanan</x-pill-button>
            <x-pill-button :href="route('contact')" variant="glass">Hubungi Kami</x-pill-button>
        </div>
        <div class="page-hero__stats" aria-label="Statistik SELI">
            <x-stat-card value="50+" label="Proyek selesai" />
            <x-stat-card value="3+" label="Tahun pengalaman" />
            <x-stat-card value="100%" label="Klien puas" />
        </div>
    </x-page-hero>

    <section class="section-shell content-split" aria-labelledby="story-title">
        <x-glass-panel class="story-panel reveal">
            <span class="section-index">01 / Profil</span>
            <h2 id="story-title">Partner transformasi digital, bukan sekadar vendor.</h2>
            <p>PT Semanggi Lentera Indonesia menyederhanakan tantangan bisnis menjadi pengalaman digital yang cepat, aman, dan mudah dikembangkan. Kami bekerja dekat dengan klien sejak pemetaan kebutuhan hingga dukungan setelah peluncuran.</p>
        </x-glass-panel>
        <x-glass-panel class="about-principles reveal">
            <span class="section-index">02 / Cara Kerja</span>
            <ul>
                <li><span>01</span><strong>Memahami konteks sebelum memilih teknologi.</strong></li>
                <li><span>02</span><strong>Menjaga kualitas engineering dan komunikasi.</strong></li>
                <li><span>03</span><strong>Mendampingi sistem untuk tumbuh jangka panjang.</strong></li>
            </ul>
        </x-glass-panel>
    </section>

    <section class="section-shell values-section" aria-labelledby="values-title">
        <x-section-heading eyebrow="Arah Kami" title="Visi dan misi" heading-id="values-title" />
        <div class="values-grid">
            <x-glass-card class="reveal">
                <span>Visi</span>
                <h3>Menjadi lentera bagi transformasi digital Indonesia.</h3>
                <p>Membantu lebih banyak bisnis memanfaatkan teknologi yang relevan, inklusif, dan berkelanjutan.</p>
            </x-glass-card>
            <x-glass-card class="reveal">
                <span>Misi</span>
                <h3>Membangun dengan empati, ketelitian, dan dampak nyata.</h3>
                <ul>
                    <li>Memahami konteks bisnis sebelum memilih teknologi.</li>
                    <li>Menjaga kualitas engineering dan komunikasi.</li>
                    <li>Mendampingi pertumbuhan sistem dalam jangka panjang.</li>
                </ul>
            </x-glass-card>
        </div>
    </section>

    <section class="section-shell team-section" aria-labelledby="team-title">
        <x-section-heading eyebrow="Tim Multidisiplin" title="Satu tim, banyak sudut pandang" description="Strategist, designer, engineer, dan quality assurance bekerja dalam satu alur yang terbuka." heading-id="team-title" align="center" />
        <ul class="team-disciplines reveal" aria-label="Disiplin dalam tim SELI">
            <li>Strategy</li>
            <li>UX Design</li>
            <li class="team-disciplines__brand">SELI</li>
            <li>Engineering</li>
            <li>Quality</li>
        </ul>
    </section>

    @php
        $technologies = [
            ['name' => 'Laravel', 'icon' => 'laravel.svg'],
            ['name' => 'React', 'icon' => 'react.svg'],
            ['name' => 'Vue.js', 'icon' => 'vuejs.svg'],
            ['name' => 'Node.js', 'icon' => 'nodejs.svg'],
            ['name' => 'Python', 'icon' => 'python.svg'],
            ['name' => 'PHP', 'icon' => 'php.svg'],
            ['name' => 'JavaScript', 'icon' => 'javascript.svg'],
            ['name' => 'AWS', 'icon' => 'aws.svg'],
            ['name' => 'Docker', 'icon' => 'docker.svg'],
            ['name' => 'GitHub', 'icon' => 'github.svg'],
        ];
    @endphp

    <section class="technology-section" aria-labelledby="technology-title">
        <div class="section-shell technology-section__heading reveal">
            <h2 id="technology-title">Teknologi Yang Kami Gunakan</h2>
            <span aria-hidden="true"></span>
        </div>
        <div class="technology-marquee" aria-label="Teknologi yang digunakan SELI">
            <div class="technology-marquee__track">
                @foreach ([false, true] as $duplicate)
                    <ul @if($duplicate) aria-hidden="true" @endif>
                        @foreach ($technologies as $technology)
                            <li>
                                <span class="technology-item__icon">
                                    <img src="{{ asset('images/technologies/'.$technology['icon']) }}" alt="" width="64" height="64">
                                </span>
                                <span>{{ $technology['name'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-section title="Mari tumbuh bersama SELI" text="Ceritakan arah bisnis Anda dan temukan langkah digital yang paling masuk akal." />
</x-site-layout>
