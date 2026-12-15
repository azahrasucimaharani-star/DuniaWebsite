@extends('admin.layout')
@section('title', 'Tambah Komponen')
@section('content')
    <header class="admin-page-heading"><div><p>Komponen statis / Baru</p><h1>Tambah komponen</h1><span>Daftarkan teks statis baru yang dapat dikelola dari dashboard.</span></div></header>
    <form method="POST" action="{{ route('admin.settings.store') }}">@csrf @include('admin.settings._form', ['submitLabel' => 'Simpan komponen'])</form>
@endsection
