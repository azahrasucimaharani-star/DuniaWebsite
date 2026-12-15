<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect(config('content.blogs'))->each(function (array $article, int $index): void {
            Article::updateOrCreate(['slug' => $article['slug']], [
                'title' => $article['title'],
                'category' => $article['category'],
                'excerpt' => $article['excerpt'],
                'content' => $article['content'],
                'is_published' => true,
                'published_at' => now()->subDays($index * 10),
            ]);
        });

        collect(config('content.projects'))->each(function (array $portfolio, int $index): void {
            Portfolio::updateOrCreate(['slug' => $portfolio['slug']], [
                'title' => $portfolio['title'],
                'category' => $portfolio['category'],
                'year' => $portfolio['year'],
                'description' => $portfolio['description'],
                'challenge' => 'Merapikan aliran informasi, mengurangi pekerjaan berulang, dan menjaga pengalaman pengguna tetap jelas di setiap perangkat.',
                'solution' => 'Arsitektur modular, antarmuka terarah, dan implementasi bertahap berdasarkan prioritas pengguna dan tujuan bisnis.',
                'is_published' => true,
                'sort_order' => $index,
            ]);
        });

        $settings = [
            ['group' => 'Perusahaan', 'key' => 'company.name', 'label' => 'Nama perusahaan', 'type' => 'text', 'value' => config('content.company.name')],
            ['group' => 'Perusahaan', 'key' => 'company.short_name', 'label' => 'Nama singkat', 'type' => 'text', 'value' => config('content.company.short_name')],
            ['group' => 'Perusahaan', 'key' => 'company.email', 'label' => 'Email', 'type' => 'email', 'value' => config('content.company.email')],
            ['group' => 'Perusahaan', 'key' => 'company.phone_display', 'label' => 'Nomor WhatsApp (tampilan)', 'type' => 'tel', 'value' => config('content.company.phone_display')],
            ['group' => 'Perusahaan', 'key' => 'company.phone', 'label' => 'Nomor WhatsApp (tautan)', 'type' => 'tel', 'value' => config('content.company.phone')],
            ['group' => 'Perusahaan', 'key' => 'company.address', 'label' => 'Alamat', 'type' => 'textarea', 'value' => config('content.company.address')],
            ['group' => 'Perusahaan', 'key' => 'company.description', 'label' => 'Deskripsi perusahaan', 'type' => 'textarea', 'value' => config('content.company.description')],
            ['group' => 'Perusahaan', 'key' => 'company.whatsapp_message', 'label' => 'Pesan awal WhatsApp', 'type' => 'textarea', 'value' => config('content.company.whatsapp_message')],
            ['group' => 'Beranda', 'key' => 'home.hero.description', 'label' => 'Deskripsi hero', 'type' => 'textarea', 'value' => config('content.home.hero.description')],
            ['group' => 'Beranda', 'key' => 'home.services.eyebrow', 'label' => 'Label bagian layanan', 'type' => 'text', 'value' => config('content.home.services.eyebrow')],
            ['group' => 'Beranda', 'key' => 'home.services.title', 'label' => 'Judul bagian layanan', 'type' => 'text', 'value' => config('content.home.services.title')],
            ['group' => 'Beranda', 'key' => 'home.services.description', 'label' => 'Deskripsi bagian layanan', 'type' => 'textarea', 'value' => config('content.home.services.description')],
            ['group' => 'Beranda', 'key' => 'home.advantages.title', 'label' => 'Judul keunggulan', 'type' => 'text', 'value' => config('content.home.advantages.title')],
            ['group' => 'Beranda', 'key' => 'home.process.title', 'label' => 'Judul alur kerja', 'type' => 'text', 'value' => config('content.home.process.title')],
            ['group' => 'Beranda', 'key' => 'home.faq.title', 'label' => 'Judul FAQ', 'type' => 'text', 'value' => config('content.home.faq.title')],
            ['group' => 'Beranda', 'key' => 'home.faq.description', 'label' => 'Deskripsi FAQ', 'type' => 'textarea', 'value' => config('content.home.faq.description')],
        ];

        collect($settings)->each(function (array $setting, int $index): void {
            SiteSetting::updateOrCreate(['key' => $setting['key']], [...$setting, 'sort_order' => $index]);
        });
    }
}
