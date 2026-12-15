@extends('admin.layout')
@section('title', 'Tambah Artikel')
@section('content')
    <header class="admin-page-heading"><div><p>Artikel / Baru</p><h1>Tambah artikel</h1><span>Susun artikel baru dan simpan sebagai draft atau langsung terbitkan.</span></div></header>
    <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">@csrf @include('admin.articles._form', ['submitLabel' => 'Simpan artikel'])</form>
@endsection
