<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash', Rule::unique('categories', 'slug')],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->whereNull('parent_id')),
            ],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['sometimes', 'boolean'],
            'translations.zh-TW.name' => ['required', 'string', 'max:120'],
            'translations.zh-TW.description' => ['nullable', 'string', 'max:2000'],
            'translations.zh-CN.name' => ['nullable', 'string', 'max:120'],
            'translations.zh-CN.description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'translations.zh-TW.name.required' => '請填寫繁體中文名稱。',
            'slug.alpha_dash' => 'Slug 僅能使用英數、破折號與底線。',
            'slug.unique' => '此Slug 已被使用。',
            'parent_id.exists' => '父分類必須是主分類。',
            'sort_order.required' => '請填寫排序值。',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'parent_id' => $this->filled('parent_id') ? $this->input('parent_id') : null,
            'slug' => filled($this->input('slug')) ? trim((string) $this->input('slug')) : null,
        ]);
    }
}
