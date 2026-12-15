@extends('admin.layout')

@section('title', 'Ringkasan')

@section('content')
    <header class="admin-page-heading admin-page-heading--dashboard">
        <div>
            <p>Ringkasan konten</p>
            <h1>Selamat datang, {{ str(auth()->user()->name)->before(' ') }}.</h1>
            <span>Pantau dan perbarui seluruh konten website dari satu ruang kerja.</span>
        </div>
        <a class="admin-button admin-button--primary" href="{{ route('admin.articles.create') }}">+ Artikel baru</a>
    </header>

    <section class="admin-metric-grid" aria-label="Statistik konten">
        <article class="admin-metric"><span>Artikel</span><strong>{{ $articleCount }}</strong><small>{{ $publishedArticleCount }} sudah terbit</small></article>
        <article class="admin-metric"><span>Portofolio</span><strong>{{ $portfolioCount }}</strong><small>{{ $publishedPortfolioCount }} ditampilkan</small></article>
        <article class="admin-metric"><span>Komponen statis</span><strong>{{ $settingCount }}</strong><small>teks dapat dikelola</small></article>
        <article class="admin-metric admin-metric--signal"><span>Status website</span><strong>Aktif</strong><small>konten tersinkron otomatis</small></article>
    </section>

    <div class="admin-dashboard-grid">
        <section class="admin-panel" aria-labelledby="recent-articles-title">
            <div class="admin-panel-heading"><div><p>Terakhir diperbarui</p><h2 id="recent-articles-title">Artikel</h2></div><a href="{{ route('admin.articles.index') }}">Lihat semua</a></div>
            <div class="admin-activity-list">
                @forelse ($recentArticles as $article)
                    <a href="{{ route('admin.articles.edit', $article) }}"><span><strong>{{ $article->title }}</strong><small>{{ $article->category }} · {{ $article->updated_at->diffForHumans() }}</small></span><i @class(['is-live' => $article->is_published])>{{ $article->is_published ? 'Terbit' : 'Draft' }}</i></a>
                @empty
                    <p class="admin-empty">Belum ada artikel.</p>
                @endforelse
            </div>
        </section>
        <section class="admin-panel" aria-labelledby="recent-portfolios-title">
            <div class="admin-panel-heading"><div><p>Terakhir diperbarui</p><h2 id="recent-portfolios-title">Portofolio</h2></div><a href="{{ route('admin.portfolios.index') }}">Lihat semua</a></div>
            <div class="admin-activity-list">
                @forelse ($recentPortfolios as $portfolio)
                    <a href="{{ route('admin.portfolios.edit', $portfolio) }}"><span><strong>{{ $portfolio->title }}</strong><small>{{ $portfolio->category }} · {{ $portfolio->year }}</small></span><i @class(['is-live' => $portfolio->is_published])>{{ $portfolio->is_published ? 'Aktif' : 'Draft' }}</i></a>
                @empty
                    <p class="admin-empty">Belum ada portofolio.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
