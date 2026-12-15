@extends('admin.layout')
@section('title', 'Edit Portofolio')
@section('content')
    <header class="admin-page-heading"><div><p>Portofolio / Edit</p><h1>Edit portofolio</h1><span>Perbarui informasi proyek dan urutan tampilnya.</span></div>@if($portfolio->is_published)<a class="admin-button admin-button--secondary" href="{{ route('projects.show', $portfolio->slug) }}" target="_blank" rel="noopener">Lihat proyek ↗</a>@endif</header>
    <form method="POST" action="{{ route('admin.portfolios.update', $portfolio) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.portfolios._form', ['submitLabel' => 'Simpan perubahan'])</form>
@endsection
