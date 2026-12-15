<x-site-layout :title="$article->title.' | Blog SELI'" :description="$article->excerpt">
    <article class="article-page">
        <header class="article-header section-shell reveal">
            <x-badge>{{ $article->category }}</x-badge>
            <h1>{{ $article->title }}</h1>
            <p>{{ $article->excerpt }}</p>
            <div>
                <span>Tim SELI</span>
                <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->locale('id')->translatedFormat('j F Y') }}</time>
                <span>{{ max(1, (int) ceil(str_word_count(implode(' ', $article->content)) / 200)) }} menit baca</span>
            </div>
        </header>
        <div class="article-visual section-shell">
            @if($article->image_path)
                <img src="{{ asset('storage/'.$article->image_path) }}" alt="{{ $article->image_alt ?: $article->title }}" width="1180" height="664">
            @else
                <span aria-hidden="true">SELI Insight</span><div class="aurora aurora--article" aria-hidden="true"></div>
            @endif
        </div>
        <div class="article-content section-shell">
            <aside><span>Bagikan</span><a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}">LinkedIn</a><a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}">X / Twitter</a></aside>
            <div>@foreach($article->content as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
        </div>
    </article>
    <x-cta-section title="Diskusikan ide Anda dengan tim SELI" text="Konsultasi awal gratis untuk membantu Anda melihat peluang dan risiko dengan lebih jelas."/>
</x-site-layout>
