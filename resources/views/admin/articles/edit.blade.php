@extends('admin.layout')
@section('title', 'Edit Artikel')
@section('content')
    <header class="admin-page-heading"><div><p>Artikel / Edit</p><h1>Edit artikel</h1><span>Perubahan akan diterapkan ke website setelah disimpan.</span></div>@if($article->is_published)<a class="admin-button admin-button--secondary" href="{{ route('blogs.show', $article->slug) }}" target="_blank" rel="noopener">Lihat artikel ↗</a>@endif</header>
    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.articles._form', ['submitLabel' => 'Simpan perubahan'])</form>
@endsection
