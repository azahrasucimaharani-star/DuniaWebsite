@if ($errors->any())
    <div class="admin-alert admin-alert--danger" role="alert"><strong>Periksa kembali isian berikut:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<div class="admin-form-grid">
    <section class="admin-form-card" aria-labelledby="article-content-title">
        <div class="admin-form-card-heading"><span>01</span><div><h2 id="article-content-title">Konten utama</h2><p>Informasi yang akan dibaca pengunjung.</p></div></div>
        <div class="admin-form">
            <div class="admin-field"><label for="title">Judul artikel</label><input id="title" name="title" type="text" value="{{ old('title', $article->title ?? '') }}" maxlength="200" required data-slug-source aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"></div>
            <div class="admin-field"><label for="slug">Slug URL</label><div class="admin-input-prefix"><span>/blogs/</span><input id="slug" name="slug" type="text" value="{{ old('slug', $article->slug ?? '') }}" maxlength="200" required data-slug-target aria-invalid="{{ $errors->has('slug') ? 'true' : 'false' }}"></div><small>Gunakan huruf kecil, angka, dan tanda hubung.</small></div>
            <div class="admin-field"><label for="category">Kategori</label><input id="category" name="category" type="text" value="{{ old('category', $article->category ?? '') }}" maxlength="100" required></div>
            <div class="admin-field"><label for="excerpt">Ringkasan</label><textarea id="excerpt" name="excerpt" rows="4" maxlength="600" required>{{ old('excerpt', $article->excerpt ?? '') }}</textarea><small>Maksimal 600 karakter untuk kartu dan metadata.</small></div>
            <div class="admin-field">
                <label for="image">Gambar utama</label>
                <div class="admin-image-field" data-image-field>
                    <div class="admin-image-preview" data-image-preview @if(!isset($article) || !$article->image_path) hidden @endif>
                        <img src="{{ isset($article) && $article->image_path ? asset('storage/'.$article->image_path) : '' }}" alt="Preview gambar artikel" width="960" height="540" data-image-preview-target>
                        <span class="admin-image-preview__label">Pratinjau gambar artikel</span>
                    </div>
                    <label class="admin-image-picker" for="image"><strong>Pilih gambar</strong><span>JPG, PNG, atau WebP · maksimal 5 MB</span></label>
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input>
                </div>
                @if(isset($article) && $article->image_path)
                    <label class="admin-checkbox" for="remove_image"><input id="remove_image" name="remove_image" type="checkbox" value="1"><span>Hapus gambar saat ini</span></label>
                @endif
            </div>
            <div class="admin-field"><label for="image_alt">Teks alternatif gambar</label><input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $article->image_alt ?? '') }}" maxlength="200"><small>Jelaskan isi atau fungsi gambar untuk pengguna pembaca layar.</small></div>
            <div class="admin-field"><label for="content">Isi artikel</label><textarea id="content" name="content" rows="16" maxlength="30000" required>{{ old('content', isset($article) ? implode("\n\n", $article->content) : '') }}</textarea><small>Pisahkan paragraf dengan satu baris kosong.</small></div>
        </div>
    </section>
    <aside class="admin-form-side">
        <section class="admin-form-card" aria-labelledby="article-publish-title">
            <div class="admin-form-card-heading"><span>02</span><div><h2 id="article-publish-title">Publikasi</h2><p>Atur visibilitas artikel.</p></div></div>
            <div class="admin-form">
                <label class="admin-switch" for="is_published"><input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $article->is_published ?? false))><span aria-hidden="true"></span><strong>Terbitkan artikel</strong></label>
                <div class="admin-field"><label for="published_at">Tanggal terbit</label><input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', isset($article) && $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}"></div>
            </div>
        </section>
        <div class="admin-form-actions"><a class="admin-button admin-button--secondary" href="{{ route('admin.articles.index') }}">Batal</a><button class="admin-button admin-button--primary" type="submit">{{ $submitLabel }}</button></div>
    </aside>
</div>
