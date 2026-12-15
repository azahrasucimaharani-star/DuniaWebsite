<x-site-layout title="Blog & Insight Digital | SELI" description="Artikel tentang software development, website, strategi digital, keamanan, dan teknologi bisnis.">
    <x-page-hero eyebrow="Blog SELI">
        <x-slot:title>Insight untuk keputusan digital yang <span>lebih jernih.</span></x-slot:title>
        <x-slot:description>Catatan praktis tentang teknologi, produk, operasional, dan transformasi bisnis dari tim SELI.</x-slot:description>
    </x-page-hero>

    <section class="section-shell blog-section" aria-labelledby="articles-title">
        <div class="blog-toolbar">
            <h2 id="articles-title">Artikel terbaru</h2>
            <div class="filter-list" role="group" aria-label="Filter artikel">
                <button type="button" class="is-active" data-filter-button="all">Semua</button>
            @foreach ($articles->pluck('category')->unique() as $category)
                    <button type="button" data-filter-button="{{ $category }}">{{ $category }}</button>
                @endforeach
            </div>
        </div>
        <div class="blog-grid" data-filter-collection>
            @foreach ($articles as $article)
                <article class="blog-card reveal" data-filter-item="{{ $article->category }}">
                    <a href="{{ route('blogs.show', $article->slug) }}">
                        <div class="blog-card__visual">
                            @if($article->image_path)
                                <img src="{{ asset('storage/'.$article->image_path) }}" alt="{{ $article->image_alt ?: $article->title }}" width="720" height="405" loading="lazy">
                            @else
                                <span aria-hidden="true">{{ str_pad($articles->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</span>
                            @endif
                            <div class="blog-card__overlay">
                                <small>{{ $article->category }} · {{ $article->published_at->locale('id')->translatedFormat('j F Y') }}</small>
                                <h3>{{ $article->title }}</h3>
                                <p>{{ $article->excerpt }}</p>
                                <span class="text-link">Baca artikel</span>
                            </div>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
        <nav class="pagination" aria-label="Paginasi artikel">
            @if ($articles->previousPageUrl())<a href="{{ $articles->previousPageUrl() }}">← Sebelumnya</a>@else<span></span>@endif
            <span>Halaman {{ $articles->currentPage() }}</span>
            @if ($articles->nextPageUrl())<a href="{{ $articles->nextPageUrl() }}">Berikutnya</a>@endif
        </nav>
    </section>

    <x-cta-section title="Punya tantangan digital untuk dibahas?" text="Tim kami siap berbagi perspektif dan membantu memetakan langkah berikutnya." />
</x-site-layout>
