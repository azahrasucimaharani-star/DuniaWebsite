@extends('admin.layout')
@section('title', 'Komponen Statis')
@section('content')
    <header class="admin-page-heading"><div><p>Content library / Komponen statis</p><h1>Komponen statis</h1><span>Ubah informasi perusahaan dan teks utama tanpa menyentuh kode.</span></div><a class="admin-button admin-button--primary" href="{{ route('admin.settings.create') }}">+ Tambah komponen</a></header>
    <div class="admin-setting-groups">
        @forelse ($settingGroups as $group => $settings)
            <section class="admin-panel" aria-labelledby="setting-group-{{ str($group)->slug() }}"><div class="admin-panel-heading"><div><p>Kelompok konten</p><h2 id="setting-group-{{ str($group)->slug() }}">{{ $group }}</h2></div><span>{{ $settings->count() }} komponen</span></div><div class="admin-setting-list">
                @foreach ($settings as $setting)
                    <article><div><strong>{{ $setting->label }}</strong><code>{{ $setting->key }}</code><p>{{ str($setting->value)->limit(110) }}</p></div><div class="admin-setting-actions"><a href="{{ route('admin.settings.edit', $setting) }}">Edit</a><form method="POST" action="{{ route('admin.settings.destroy', $setting) }}" data-confirm="Hapus komponen ini? Nilai bawaan kode dapat kembali digunakan.">@csrf @method('DELETE')<button type="submit">Hapus</button></form></div></article>
                @endforeach
            </div></section>
        @empty
            <div class="admin-panel admin-empty">Belum ada komponen statis.</div>
        @endforelse
    </div>
@endsection
