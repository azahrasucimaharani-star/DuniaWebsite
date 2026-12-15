<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UpdateArticleRequest extends AdminContentRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:200', 'alpha_dash:ascii', Rule::unique('articles', 'slug')->ignore($this->route('article'))],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:600'],
            'image' => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max('5mb')],
            'image_alt' => ['nullable', 'string', 'max:200'],
            'remove_image' => ['nullable', 'boolean'],
            'content' => ['required', 'string', 'max:30000'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['title' => 'Judul', 'slug' => 'Slug', 'category' => 'Kategori', 'excerpt' => 'Ringkasan', 'image' => 'Gambar utama', 'image_alt' => 'Teks alternatif gambar', 'content' => 'Isi artikel', 'published_at' => 'Tanggal terbit'];
    }
}
