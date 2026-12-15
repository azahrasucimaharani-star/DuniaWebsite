@extends('admin.layout')
@section('title', 'Edit Komponen')
@section('content')
    <header class="admin-page-heading"><div><p>Komponen statis / Edit</p><h1>Edit komponen</h1><span>Nilai baru langsung digunakan website setelah disimpan.</span></div></header>
    <form method="POST" action="{{ route('admin.settings.update', $setting) }}">@csrf @method('PUT') @include('admin.settings._form', ['submitLabel' => 'Simpan perubahan'])</form>
@endsection
