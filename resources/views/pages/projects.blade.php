<x-site-layout title="Referensi & Portofolio | SELI" description="Pilihan proyek website, enterprise, mobile, edutech, dan e-commerce yang dikerjakan SELI.">
    <x-page-hero eyebrow="Referensi">
        <x-slot:title>Sistem digital untuk konteks yang <span>berbeda.</span></x-slot:title>
        <x-slot:description>Setiap proyek dimulai dari masalah nyata. Jelajahi contoh pendekatan kami di berbagai industri dan format produk.</x-slot:description>
    </x-page-hero>

    <section class="section-shell portfolio-section" aria-labelledby="portfolio-title">
        <h2 id="portfolio-title" class="sr-only">Daftar proyek</h2>
        <div class="filter-list" role="group" aria-label="Filter kategori">
            <button type="button" class="is-active" data-filter-button="all">Semua</button>
            @foreach ($projects->pluck('category')->unique() as $category)
                <button type="button" data-filter-button="{{ $category }}">{{ $category }}</button>
            @endforeach
        </div>
        <div class="project-grid" data-filter-collection>
            @foreach ($projects as $project)
                <article class="project-card reveal" data-filter-item="{{ $project->category }}">
                    <a href="{{ route('projects.show', $project->slug) }}">
                        <div class="project-card__visual">
                            @if($project->image_path)
                                <img src="{{ asset('storage/'.$project->image_path) }}" alt="{{ $project->image_alt ?: $project->title }}" width="960" height="640" loading="lazy">
                            @else
                                <span aria-hidden="true">{{ $project->year }}</span><i aria-hidden="true"></i>
                            @endif
                        </div>
                        <div>
                            <small>{{ $project->category }}</small>
                            <h3>{{ $project->title }}</h3>
                            <p>{{ $project->description }}</p>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    </section>

    <x-cta-section title="Proyek berikutnya bisa milik Anda" text="Mari bangun solusi yang relevan dengan tantangan dan target bisnis Anda." />
</x-site-layout>
