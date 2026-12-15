@extends('admin.layout')

@section('title', 'Artikel')

@section('content')
    <header class="admin-page-heading">
        <div><p>Content library / Artikel</p><h1>Artikel</h1><span>Kelola insight, jadwal terbit, dan status publikasi.</span></div>
        <a class="admin-button admin-button--primary" href="{{ route('admin.articles.create') }}">+ Tambah artikel</a>
    </header>
    <section class="admin-table-panel" aria-labelledby="article-list-title">
        <h2 id="article-list-title" class="sr-only">Daftar artikel</h2>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th scope="col">Judul</th><th scope="col">Kategori</th><th scope="col">Status</th><th scope="col">Diperbarui</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td><strong>{{ $article->title }}</strong><small>/{{ $article->slug }}</small></td>
                            <td>{{ $article->category }}</td>
                            <td><span @class(['admin-status', 'admin-status--live' => $article->is_published])>{{ $article->is_published ? 'Terbit' : 'Draft' }}</span></td>
                            <td><time datetime="{{ $article->updated_at->toDateString() }}">{{ $article->updated_at->locale('id')->translatedFormat('j M Y') }}</time></td>
                            <td class="admin-table-actions"><a href="{{ route('admin.articles.edit', $article) }}">Edit</a><form method="POST" action="{{ route('admin.articles.destroy', $article) }}" data-confirm="Hapus artikel ini secara permanen?">@csrf @method('DELETE')<button type="submit">Hapus</button></form></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="admin-empty">Belum ada artikel. Tambahkan artikel pertama Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $articles->links() }}
    </section>
@endsection
