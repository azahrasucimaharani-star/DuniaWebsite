@php($company = config('content.company'))
<footer class="site-footer">
    <div class="section-shell footer-inner">
        <div class="footer-grid">
            <div class="footer-intro">
                <a href="{{ route('home') }}" class="brand footer-logo" aria-label="SELI, kembali ke Beranda">
                    <span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span>
                    <strong>SELI</strong>
                </a>
                <p>{{ $company['description'] }}</p>
                <a class="footer-contact-pill" href="mailto:{{ $company['email'] }}">
                    <svg aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="4" /><path d="m4 7 8 6 8-6" /></svg>
                    <span>{{ $company['email'] }}</span>
                </a>
            </div>

            <nav class="footer-column" aria-labelledby="footer-explore-title">
                <h2 id="footer-explore-title">Jelajahi</h2>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('services') }}">Layanan</a></li>
                    <li><a href="{{ route('projects') }}">Referensi</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </nav>

            <nav class="footer-column" aria-labelledby="footer-services-title">
                <h2 id="footer-services-title">Layanan Kami</h2>
                <ul>
                    <li><a href="{{ route('services.show', 'web-programming') }}">Web Programming</a></li>
                    <li><a href="{{ route('services.show', 'software-development') }}">Software Development</a></li>
                    <li><a href="{{ route('services.show', 'company-profile') }}">Company Profile & UMKM</a></li>
                    <li><a href="{{ route('services.show', 'redesain-website') }}">Redesain Website</a></li>
                </ul>
            </nav>

            <div class="footer-column footer-contact">
                <h2>Hubungi Kami</h2>
                <address>
                    <a class="footer-primary-link" href="{{ route('contact') }}">Kontak dan kerja sama</a>
                    <a href="{{ route('whatsapp') }}">WhatsApp<br>{{ $company['phone_display'] }}</a>
                    <a href="https://maps.google.com/?q={{ urlencode($company['address']) }}">Yogyakarta, Indonesia</a>
                </address>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2026 PT Semanggi Lentera Indonesia. Hak Cipta Dilindungi.</p>
            <a href="#main-content">Kembali ke atas <span aria-hidden="true">↑</span></a>
        </div>
    </div>
</footer>
