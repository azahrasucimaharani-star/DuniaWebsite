<x-site-layout title="Produk Digital | SELI" description="Produk digital modular dari SELI untuk operasional, pembelajaran, dan commerce.">
    <x-page-hero eyebrow="Produk SELI">
        <x-slot:title>Produk modular untuk <span>pertumbuhan nyata.</span></x-slot:title>
        <x-slot:description>Fondasi siap pakai yang dapat dikonfigurasi dan dikembangkan mengikuti karakter organisasi Anda.</x-slot:description>
    </x-page-hero>

    <section class="section-shell products-grid" aria-label="Daftar produk">
        @foreach ($products as $product)
            <x-glass-card class="product-card reveal">
                <div class="product-card__visual" aria-hidden="true"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><i></i></div>
                <x-badge>{{ $product['type'] }}</x-badge>
                <h2>{{ $product['name'] }}</h2>
                <p>{{ $product['description'] }}</p>
                <x-pill-button :href="route('contact')" variant="glass">Minta Demo</x-pill-button>
            </x-glass-card>
        @endforeach
    </section>

    <x-cta-section title="Butuh produk dengan konfigurasi khusus?" text="Kami dapat menyesuaikan modul, alur, hak akses, dan integrasi untuk kebutuhan Anda." />
</x-site-layout>
