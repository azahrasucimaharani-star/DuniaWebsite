# SELI — Company Profile

Remake resmi website **PT Semanggi Lentera Indonesia (SELI)** dengan Laravel Blade, Tailwind CSS v4, dan JavaScript ringan. Arah visual menggabungkan jendela imersif bertema aurora dengan antarmuka kaca bergaya spatial/visionOS.

## Kebutuhan

- PHP 8.4+
- Composer
- Node.js dan npm

## Instalasi

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
```

## Menjalankan proyek

Jalankan server Laravel dan Vite di terminal terpisah:

```bash
php artisan serve
npm run dev
```

Website tersedia di URL yang ditampilkan oleh Artisan, biasanya `http://localhost:8000`.

## Build produksi

```bash
npm run build
```

## Test dan formatter

```bash
php artisan test --compact
vendor/bin/pint --format agent
```

## Mengedit konten

Seluruh copy utama, menu, layanan, proyek, produk, blog, FAQ, nomor telepon, dan WhatsApp berada di:

```text
config/content.php
```

Setelah mengubah konfigurasi pada environment yang memakai config cache, jalankan:

```bash
php artisan config:clear
```

Nomor `1234567890` berasal dari website lama dan diperlakukan sebagai placeholder. Ganti `company.phone` dan `company.phone_display` dengan nomor produksi sebelum deployment.

## Aset brand dan hero

- Letakkan logo produksi di `public/images/logo.png`. Jika file belum ada, website menampilkan wordmark SELI berbasis CSS.
- Hero utama dibuat sepenuhnya dengan CSS dan SVG lokal sehingga tidak membutuhkan gambar eksternal.
- Jika ingin memakai gambar hero sendiri, tambahkan aset WebP/AVIF di `public/images/` lalu gunakan sebagai lapisan background pada `.night-scene` di `resources/css/app.css`. Pertahankan gradient sebagai fallback.

## Struktur utama

```text
app/Http/Controllers/PageController.php  Routing halaman dan data view
app/Http/Requests/ContactRequest.php     Validasi formulir kontak
config/content.php                       Sumber seluruh konten
resources/views/components/              Komponen Blade reusable
resources/views/pages/                   Halaman website
resources/css/app.css                    Design tokens dan visual system
resources/js/app.js                      Menu, carousel, FAQ, motion, filter
routes/web.php                            Sitemap dan named routes
```

## SEO dan aksesibilitas

- Metadata title, description, canonical, Open Graph, dan Twitter Card tersedia di layout.
- Beranda menyertakan schema Organization dan FAQ.
- Seluruh halaman menggunakan struktur heading semantik, skip link, focus ring, label formulir, keyboard controls, dan reduced-motion fallback.
