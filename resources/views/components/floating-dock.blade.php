@if (request()->routeIs('home'))
    <aside class="section-dock" aria-label="Navigasi bagian halaman">
        <a href="#main-content" aria-label="Ke bagian atas"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 19V5m-6 6 6-6 6 6"/></svg></a>
        <a href="#services" aria-label="Ke bagian layanan"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 0h6v6h-6z"/></svg></a>
        <a href="#process" aria-label="Ke bagian alur kerja"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14M5 12h14M5 19h14"/></svg></a>
        <a href="#faq" aria-label="Ke bagian FAQ"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M9.5 9a3 3 0 1 1 4.7 2.5c-1.2.8-2.2 1.3-2.2 3M12 18h.01"/></svg></a>
    </aside>
@endif
<a class="whatsapp-float" href="{{ route('whatsapp') }}" aria-label="Konsultasi sekarang melalui WhatsApp">
    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M20 11.5a8 8 0 0 1-11.8 7l-4.2 1.2 1.2-4A8 8 0 1 1 20 11.5Z"/><path d="M8.5 8.5c.5 3 2 4.5 5 5l1.3-1.3 2.2 1v2c0 .6-.4 1-1 1-5 0-9-4-9-9 0-.6.4-1 1-1h2l1 2.2z"/></svg>
    <span>Konsultasi Sekarang</span>
</a>
