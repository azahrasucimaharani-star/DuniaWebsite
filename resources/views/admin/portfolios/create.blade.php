@extends('admin.layout')
@section('title', 'Tambah Portofolio')
@section('content')
    <header class="admin-page-heading"><div><p>Portofolio / Baru</p><h1>Tambah portofolio</h1><span>Dokumentasikan proyek dan tampilkan hasil kerja terbaik SELI.</span></div></header>
    <form method="POST" action="{{ route('admin.portfolios.store') }}" enctype="multipart/form-data">@csrf @include('admin.portfolios._form', ['submitLabel' => 'Simpan portofolio'])</form>
@endsection
