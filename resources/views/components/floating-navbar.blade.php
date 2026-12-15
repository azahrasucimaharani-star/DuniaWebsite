@php($navigation = config('content.navigation'))
<header @class(['site-header', 'site-header--home' => request()->routeIs('home')]) data-site-header @if(request()->routeIs('home')) data-home-header @endif>
    @if (request()->routeIs('home'))
        <div class="site-header__inner site-header__inner--home">
            <nav class="home-nav home-nav--left" aria-label="Navigasi utama bagian kiri">
                <a href="{{ route('home') }}" class="is-active">Beranda</a>
                <a href="{{ route('about') }}">Tentang Kami</a>
                <div class="nav-services">
                    <button type="button" data-services-toggle aria-expanded="false" aria-controls="services-menu-home">Layanan <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" /></svg></button>
                    <div class="mega-menu" id="services-menu-home" hidden>
                        @foreach (config('content.service_menu') as $category => $items)
                            <div>
                                <p>{{ $category }}</p>
                                <ul>
                                    @foreach ($items as $service)
                                        <li><a href="{{ route('services.show', $service['slug']) }}">{{ $service['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </nav>
            <a href="{{ route('home') }}" class="brand brand--home" aria-label="SELI, kembali ke Beranda">
                @if (file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="SELI" width="112" height="40">
                @else
                    <span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span><strong>SELI</strong>
                @endif
            </a>
            <nav class="home-nav home-nav--right" aria-label="Navigasi utama bagian kanan">
                <a href="{{ route('projects') }}">Referensi</a>
                <a href="{{ route('blogs') }}">Blog</a>
                <a href="{{ route('contact') }}">Kontak</a>
                <a class="home-nav__cta" href="{{ route('whatsapp') }}">Hubungi Kami</a>
            </nav>
            <button type="button" class="menu-toggle" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                <span></span><span></span>
            </button>
        </div>
        <div class="site-header__inner site-header__inner--standard-home">
            <a href="{{ route('home') }}" class="brand" aria-label="SELI, kembali ke Beranda">
                @if (file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="SELI" width="112" height="40">
                @else
                    <span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span><strong>SELI</strong>
                @endif
            </a>
            <nav class="nav-pill" aria-label="Navigasi utama">
                <ul>
                    @foreach ($navigation as $item)
                        @if ($item['route'] === 'services')
                            <li class="nav-services">
                                <button type="button" data-services-toggle aria-expanded="false" aria-controls="services-menu-home-standard">Layanan <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" /></svg></button>
                                <div class="mega-menu" id="services-menu-home-standard" hidden>
                                    @foreach (config('content.service_menu') as $category => $items)
                                        <div>
                                            <p>{{ $category }}</p>
                                            <ul>
                                                @foreach ($items as $service)
                                                    <li><a href="{{ route('services.show', $service['slug']) }}">{{ $service['label'] }}</a></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </li>
                        @else
                            <li><a href="{{ route($item['route']) }}" @class(['is-active' => request()->routeIs($item['route'])])>{{ $item['label'] }}</a></li>
                        @endif
                    @endforeach
                </ul>
            </nav>
            <x-pill-button class="header-cta" :href="route('whatsapp')">Hubungi Kami</x-pill-button>
        </div>
    @else
    <div class="site-header__inner">
        <a href="{{ route('home') }}" class="brand" aria-label="SELI, kembali ke Beranda">
            @if (file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="SELI" width="112" height="40">
            @else
                <span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span><strong>SELI</strong>
            @endif
        </a>
        <nav class="nav-pill" aria-label="Navigasi utama">
            <ul>
                @foreach ($navigation as $item)
                    @if ($item['route'] === 'services')
                        <li class="nav-services">
                            <button type="button" data-services-toggle aria-expanded="false" aria-controls="services-menu">Layanan <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></button>
                            <div class="mega-menu" id="services-menu" hidden>
                                @foreach (config('content.service_menu') as $category => $items)
                                    <div>
                                        <p>{{ $category }}</p>
                                        <ul>
                                            @foreach ($items as $service)
                                                <li><a href="{{ route('services.show', $service['slug']) }}">{{ $service['label'] }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </li>
                    @else
                        <li><a href="{{ route($item['route']) }}" @class(['is-active' => request()->routeIs($item['route'])])>{{ $item['label'] }}</a></li>
                    @endif
                @endforeach
            </ul>
        </nav>
        <x-pill-button class="header-cta" :href="route('whatsapp')">Hubungi Kami</x-pill-button>
        <button type="button" class="menu-toggle" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
            <span></span><span></span>
        </button>
    </div>
    @endif
    <div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Menu navigasi" hidden>
        <div class="mobile-menu__inner">
            <p>Navigasi</p>
            <ul>
                @foreach ($navigation as $item)
                    <li><a href="{{ route($item['route']) }}">{{ $item['label'] }}</a></li>
                @endforeach
                <li><a href="{{ route('products') }}">Produk</a></li>
            </ul>
            <x-pill-button :href="route('whatsapp')">Hubungi Kami</x-pill-button>
        </div>
    </div>
</header>
