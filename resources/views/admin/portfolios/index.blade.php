@extends('admin.layout')
@section('title', 'Portofolio')
@section('content')
    <header class="admin-page-heading"><div><p>Content library / Portofolio</p><h1>Portofolio</h1><span>Kelola proyek, studi kasus, dan urutan tampil di website.</span></div><a class="admin-button admin-button--primary" href="{{ route('admin.portfolios.create') }}">+ Tambah portofolio</a></header>
    <section class="admin-table-panel" aria-labelledby="portfolio-list-title">
        <h2 id="portfolio-list-title" class="sr-only">Daftar portofolio</h2>
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th scope="col">Proyek</th><th scope="col">Kategori</th><th scope="col">Tahun</th><th scope="col">Status</th><th scope="col">Urutan</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead><tbody>
            @forelse ($portfolios as $portfolio)
                <tr><td><strong>{{ $portfolio->title }}</strong><small>/{{ $portfolio->slug }}</small></td><td>{{ $portfolio->category }}</td><td>{{ $portfolio->year }}</td><td><span @class(['admin-status', 'admin-status--live' => $portfolio->is_published])>{{ $portfolio->is_published ? 'Aktif' : 'Draft' }}</span></td><td>{{ $portfolio->sort_order }}</td><td class="admin-table-actions"><a href="{{ route('admin.portfolios.edit', $portfolio) }}">Edit</a><form method="POST" action="{{ route('admin.portfolios.destroy', $portfolio) }}" data-confirm="Hapus portofolio ini secara permanen?">@csrf @method('DELETE')<button type="submit">Hapus</button></form></td></tr>
            @empty
                <tr><td colspan="6" class="admin-empty">Belum ada portofolio. Tambahkan proyek pertama Anda.</td></tr>
            @endforelse
        </tbody></table></div>
        {{ $portfolios->links() }}
    </section>
@endsection
