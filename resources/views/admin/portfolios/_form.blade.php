@if ($errors->any())<div class="admin-alert admin-alert--danger" role="alert"><strong>Periksa kembali isian berikut:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="admin-form-grid">
    <section class="admin-form-card" aria-labelledby="portfolio-content-title">
        <div class="admin-form-card-heading"><span>01</span><div><h2 id="portfolio-content-title">Informasi proyek</h2><p>Identitas dan cerita utama studi kasus.</p></div></div>
        <div class="admin-form">
            <div class="admin-field"><label for="title">Nama proyek</label><input id="title" name="title" type="text" value="{{ old('title', $portfolio->title ?? '') }}" maxlength="200" required data-slug-source></div>
            <div class="admin-field"><label for="slug">Slug URL</label><div class="admin-input-prefix"><span>/projects/</span><input id="slug" name="slug" type="text" value="{{ old('slug', $portfolio->slug ?? '') }}" maxlength="200" required data-slug-target></div></div>
            <div class="admin-form-row"><div class="admin-field"><label for="category">Kategori</label><input id="category" name="category" type="text" value="{{ old('category', $portfolio->category ?? '') }}" maxlength="100" required></div><div class="admin-field"><label for="year">Tahun</label><input id="year" name="year" type="number" min="2000" max="2100" value="{{ old('year', $portfolio->year ?? now()->year) }}" required></div></div>
            <div class="admin-field"><label for="description">Deskripsi singkat</label><textarea id="description" name="description" rows="4" maxlength="2000" required>{{ old('description', $portfolio->description ?? '') }}</textarea></div>
            <div class="admin-field">
                <label for="image">Gambar proyek</label>
                <div class="admin-image-field" data-image-field>
                    <div class="admin-image-preview" data-image-preview @if(!isset($portfolio) || !$portfolio->image_path) hidden @endif>
                        <img src="{{ isset($portfolio) && $portfolio->image_path ? asset('storage/'.$portfolio->image_path) : '' }}" alt="Preview gambar portofolio" width="960" height="540" data-image-preview-target>
                        <span class="admin-image-preview__label">Pratinjau gambar portofolio</span>
                    </div>
                    <label class="admin-image-picker" for="image"><strong>Pilih gambar</strong><span>JPG, PNG, atau WebP · maksimal 5 MB</span></label>
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input>
                </div>
                @if(isset($portfolio) && $portfolio->image_path)
                    <label class="admin-checkbox" for="remove_image"><input id="remove_image" name="remove_image" type="checkbox" value="1"><span>Hapus gambar saat ini</span></label>
                @endif
            </div>
            <div class="admin-field"><label for="image_alt">Teks alternatif gambar</label><input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $portfolio->image_alt ?? '') }}" maxlength="200"><small>Jelaskan visual proyek secara singkat dan bermakna.</small></div>
            <div class="admin-field"><label for="challenge">Tantangan</label><textarea id="challenge" name="challenge" rows="5" maxlength="5000">{{ old('challenge', $portfolio->challenge ?? '') }}</textarea></div>
            <div class="admin-field"><label for="solution">Solusi</label><textarea id="solution" name="solution" rows="5" maxlength="5000">{{ old('solution', $portfolio->solution ?? '') }}</textarea></div>
        </div>
    </section>
    <aside class="admin-form-side"><section class="admin-form-card" aria-labelledby="portfolio-display-title"><div class="admin-form-card-heading"><span>02</span><div><h2 id="portfolio-display-title">Tampilan</h2><p>Atur visibilitas dan posisi.</p></div></div><div class="admin-form"><label class="admin-switch" for="is_published"><input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $portfolio->is_published ?? false))><span aria-hidden="true"></span><strong>Tampilkan di website</strong></label><div class="admin-field"><label for="sort_order">Nomor urut</label><input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $portfolio->sort_order ?? 0) }}" required><small>Nomor lebih kecil tampil lebih dahulu.</small></div></div></section><div class="admin-form-actions"><a class="admin-button admin-button--secondary" href="{{ route('admin.portfolios.index') }}">Batal</a><button class="admin-button admin-button--primary" type="submit">{{ $submitLabel }}</button></div></aside>
</div>
