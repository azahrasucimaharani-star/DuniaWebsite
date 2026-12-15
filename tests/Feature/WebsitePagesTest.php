<?php

use Database\Seeders\ContentSeeder;

beforeEach(function () {
    $this->seed(ContentSeeder::class);
});

test('the public sitemap pages render their expected content', function (string $url, string $content) {
    $response = $this->get($url);

    $response->assertOk()->assertSee($content);
})->with([
    'home' => ['/', 'Jasa Pembuatan Website'],
    'about' => ['/about', 'Kami membangun solusi digital'],
    'services' => ['/services', 'Dari website hingga sistem'],
    'service detail' => ['/services/detail/company-profile', 'Company Profile'],
    'products' => ['/products', 'SeliDesk'],
    'projects' => ['/projects', 'Portal Layanan Publik'],
    'project detail' => ['/projects/portal-layanan-publik', 'Portal Layanan Publik'],
    'blogs' => ['/blogs', 'Cara Memilih Software House'],
    'article' => ['/blogs/memilih-software-house', 'Cara Memilih Software House untuk Proyek Bisnis'],
    'contact' => ['/contact', 'Ceritakan Kebutuhan Anda'],
]);

test('unknown content detail routes return not found', function (string $url) {
    $this->get($url)->assertNotFound();
})->with([
    '/services/detail/tidak-ada',
    '/projects/tidak-ada',
    '/blogs/tidak-ada',
]);

test('the contact form validates required fields with Indonesian messages', function () {
    $response = $this->from('/contact')->post('/contact');

    $response
        ->assertRedirect('/contact')
        ->assertInvalid([
            'name' => 'Nama wajib diisi.',
            'email' => 'Email wajib diisi.',
            'phone' => 'Telepon wajib diisi.',
            'service' => 'Layanan wajib diisi.',
            'message' => 'Pesan wajib diisi.',
        ]);
});

test('a valid contact request shows a success confirmation', function () {
    $response = $this->from('/contact')->post('/contact', [
        'name' => 'Rani Wijaya',
        'email' => 'rani@example.com',
        'phone' => '081234567890',
        'service' => 'Company Profile & UMKM',
        'message' => 'Saya ingin mendiskusikan website baru untuk perusahaan.',
    ]);

    $response
        ->assertRedirect('/contact')
        ->assertSessionHas('status', 'Terima kasih. Pesan Anda telah diterima dan tim kami akan segera menghubungi Anda.');
});

test('the whatsapp endpoint redirects to the configured chat number', function () {
    $response = $this->get('/whatsapp');

    $response->assertRedirectContains('https://wa.me/1234567890');
});
