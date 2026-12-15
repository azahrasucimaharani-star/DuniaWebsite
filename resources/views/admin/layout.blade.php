<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | Admin SELI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <a class="skip-link" href="#admin-content">Lewati ke konten utama</a>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span aria-hidden="true">S</span>
                <span><strong>SELI</strong><small>Content desk</small></span>
            </a>
            <nav class="admin-nav" aria-label="Navigasi administrator">
                <p>Workspace</p>
                <a href="{{ route('admin.dashboard') }}" @class(['is-active' => request()->routeIs('admin.dashboard')])><span aria-hidden="true">01</span>Ringkasan</a>
                <a href="{{ route('admin.articles.index') }}" @class(['is-active' => request()->routeIs('admin.articles.*')])><span aria-hidden="true">02</span>Artikel</a>
                <a href="{{ route('admin.portfolios.index') }}" @class(['is-active' => request()->routeIs('admin.portfolios.*')])><span aria-hidden="true">03</span>Portofolio</a>
                <a href="{{ route('admin.settings.index') }}" @class(['is-active' => request()->routeIs('admin.settings.*')])><span aria-hidden="true">04</span>Komponen statis</a>
            </nav>
            <div class="admin-sidebar-footer">
                <a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat website <span aria-hidden="true">↗</span></a>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Keluar</button></form>
            </div>
        </aside>

        <div class="admin-workspace">
            <header class="admin-topbar">
                <div>
                    <span>Administrator</span>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>
                <time datetime="{{ now()->toDateString() }}">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</time>
            </header>
            <main id="admin-content" class="admin-main" tabindex="-1">
                @if (session('status'))
                    <div class="admin-alert admin-alert--success" role="status" data-form-feedback tabindex="-1">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
