<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateSiteSettingRequest extends AdminContentRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'group' => ['required', 'string', 'max:100'],
            'key' => ['required', 'string', 'max:150', 'regex:/^[a-z0-9._-]+$/', Rule::unique('site_settings', 'key')->ignore($this->route('setting'))],
            'label' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(['text', 'textarea', 'email', 'tel', 'url'])],
            'value' => ['nullable', 'string', 'max:10000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['group' => 'Grup', 'key' => 'Kunci', 'label' => 'Label', 'type' => 'Tipe input', 'value' => 'Nilai', 'sort_order' => 'Urutan'];
    }
}
