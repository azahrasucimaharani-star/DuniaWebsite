<?php

use App\Models\Article;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::factory()->create(['is_admin' => true]);
});

test('administrator can create update and delete an article', function () {
    Storage::fake('public');

    $payload = [
        'title' => 'Strategi Digital yang Efektif',
        'slug' => 'strategi-digital-efektif',
        'category' => 'Strategi',
        'excerpt' => 'Ringkasan artikel strategi digital.',
        'content' => "Paragraf pertama.\n\nParagraf kedua.",
        'is_published' => '1',
        'published_at' => now()->subMinute()->format('Y-m-d H:i:s'),
        'image' => UploadedFile::fake()->image('article.jpg', 1200, 675),
        'image_alt' => 'Tim berdiskusi tentang strategi digital',
    ];

    $this->actingAs($this->admin)->post(route('admin.articles.store'), $payload)
        ->assertRedirect(route('admin.articles.index'));

    $article = Article::where('slug', $payload['slug'])->firstOrFail();
    expect($article->content)->toBe(['Paragraf pertama.', 'Paragraf kedua.']);
    Storage::disk('public')->assertExists($article->image_path);
    $oldImagePath = $article->image_path;

    $this->actingAs($this->admin)->put(route('admin.articles.update', $article), [
        ...$payload,
        'title' => 'Strategi Digital untuk Bisnis',
        'image' => UploadedFile::fake()->image('article-new.webp', 1200, 675),
    ])->assertRedirect(route('admin.articles.index'));

    $this->assertDatabaseHas('articles', ['id' => $article->id, 'title' => 'Strategi Digital untuk Bisnis']);
    Storage::disk('public')->assertMissing($oldImagePath);
    $article->refresh();
    Storage::disk('public')->assertExists($article->image_path);
    $this->get(route('blogs.show', $article->slug))
        ->assertOk()
        ->assertSee(asset('storage/'.$article->image_path))
        ->assertSee('Tim berdiskusi tentang strategi digital');

    $this->actingAs($this->admin)->delete(route('admin.articles.destroy', $article))
        ->assertRedirect(route('admin.articles.index'));

    $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    Storage::disk('public')->assertEmpty();
});

test('article input is validated and dangerous content is escaped publicly', function () {
    $this->actingAs($this->admin)->post(route('admin.articles.store'), [
        'title' => '',
        'slug' => 'slug tidak valid',
    ])->assertSessionHasErrors(['title', 'slug', 'category', 'excerpt', 'content']);

    $article = Article::factory()->create([
        'title' => '<script>alert("xss")</script>',
        'slug' => 'safe-article',
    ]);

    $this->get(route('blogs.show', $article->slug))
        ->assertOk()
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee('<script>alert("xss")</script>', false);
});

test('administrator can manage a portfolio', function () {
    Storage::fake('public');

    $payload = [
        'title' => 'Portal Pelayanan Warga',
        'slug' => 'portal-pelayanan-warga',
        'category' => 'Website',
        'year' => 2026,
        'description' => 'Portal pelayanan terpadu untuk warga.',
        'challenge' => 'Informasi tersebar di banyak kanal.',
        'solution' => 'Satu portal dengan alur layanan terarah.',
        'is_published' => '1',
        'sort_order' => 2,
        'image' => UploadedFile::fake()->image('project.png', 1200, 800),
        'image_alt' => 'Tampilan portal pelayanan warga',
    ];

    $this->actingAs($this->admin)->post(route('admin.portfolios.store'), $payload)
        ->assertRedirect(route('admin.portfolios.index'));

    $portfolio = Portfolio::where('slug', $payload['slug'])->firstOrFail();
    Storage::disk('public')->assertExists($portfolio->image_path);
    $this->get(route('projects.show', $portfolio->slug))
        ->assertOk()
        ->assertSee(asset('storage/'.$portfolio->image_path))
        ->assertSee('Tampilan portal pelayanan warga');

    $this->actingAs($this->admin)->put(route('admin.portfolios.update', $portfolio), [
        ...$payload,
        'sort_order' => 1,
        'image' => UploadedFile::fake()->image('project-new.webp', 1200, 800),
    ])
        ->assertRedirect(route('admin.portfolios.index'));

    $this->assertDatabaseHas('portfolios', ['id' => $portfolio->id, 'sort_order' => 1]);

    $this->actingAs($this->admin)->delete(route('admin.portfolios.destroy', $portfolio))
        ->assertRedirect(route('admin.portfolios.index'));

    $this->assertDatabaseMissing('portfolios', ['id' => $portfolio->id]);
    Storage::disk('public')->assertEmpty();
});

test('administrator can remove an existing image without uploading a replacement', function () {
    Storage::fake('public');
    Storage::disk('public')->put('articles/existing.jpg', 'image-content');

    $article = Article::factory()->create([
        'image_path' => 'articles/existing.jpg',
        'image_alt' => 'Gambar lama',
    ]);

    $this->actingAs($this->admin)->put(route('admin.articles.update', $article), [
        'title' => $article->title,
        'slug' => $article->slug,
        'category' => $article->category,
        'excerpt' => $article->excerpt,
        'content' => implode("\n\n", $article->content),
        'remove_image' => '1',
        'is_published' => '1',
        'published_at' => $article->published_at->format('Y-m-d H:i:s'),
    ])->assertRedirect(route('admin.articles.index'));

    expect($article->fresh()->image_path)->toBeNull()
        ->and($article->fresh()->image_alt)->toBeNull();
    Storage::disk('public')->assertMissing('articles/existing.jpg');
});

test('uploaded visual must be a supported image under five megabytes', function () {
    Storage::fake('public');

    $article = Article::factory()->make();

    $this->actingAs($this->admin)->post(route('admin.articles.store'), [
        'title' => $article->title,
        'slug' => $article->slug,
        'category' => $article->category,
        'excerpt' => $article->excerpt,
        'content' => implode("\n\n", $article->content),
        'image' => UploadedFile::fake()->create('payload.svg', 100, 'image/svg+xml'),
    ])->assertSessionHasErrors('image');

    Storage::disk('public')->assertEmpty();
});

test('administrator can update a static component used by the public website', function () {
    $setting = SiteSetting::factory()->create([
        'key' => 'company.description',
        'label' => 'Deskripsi perusahaan',
        'type' => 'textarea',
    ]);

    $this->actingAs($this->admin)->put(route('admin.settings.update', $setting), [
        'group' => 'Perusahaan',
        'key' => 'company.description',
        'label' => 'Deskripsi perusahaan',
        'type' => 'textarea',
        'value' => 'Partner teknologi untuk pertumbuhan bisnis Indonesia.',
        'sort_order' => 1,
    ])->assertRedirect(route('admin.settings.index'));

    $this->get(route('about'))->assertOk()->assertSee('Partner teknologi untuk pertumbuhan bisnis Indonesia.');
});

test('non administrator is forbidden from content management', function () {
    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)->get(route('admin.articles.index'))->assertForbidden();
    $this->actingAs($user)->post(route('admin.articles.store'), [])->assertForbidden();
});
