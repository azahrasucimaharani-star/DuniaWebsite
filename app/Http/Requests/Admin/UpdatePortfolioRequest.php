<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UpdatePortfolioRequest extends AdminContentRequest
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
            'slug' => ['required', 'string', 'max:200', 'alpha_dash:ascii', Rule::unique('portfolios', 'slug')->ignore($this->route('portfolio'))],
            'category' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'between:2000,2100'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max('5mb')],
            'image_alt' => ['nullable', 'string', 'max:200'],
            'remove_image' => ['nullable', 'boolean'],
            'challenge' => ['nullable', 'string', 'max:5000'],
            'solution' => ['nullable', 'string', 'max:5000'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['title' => 'Judul', 'slug' => 'Slug', 'category' => 'Kategori', 'year' => 'Tahun', 'description' => 'Deskripsi', 'image' => 'Gambar proyek', 'image_alt' => 'Teks alternatif gambar', 'challenge' => 'Tantangan', 'solution' => 'Solusi', 'sort_order' => 'Urutan'];
    }
}
