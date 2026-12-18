<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCategoryRequest extends FormRequest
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
        /** @var Category $category */
        $category = $this->route('category');

        return [
            'slug' => [
                'nullable',
                'string',
                'max:120',
                'alpha_dash',
                Rule::unique('categories', 'slug')->ignore($category->id),
            ],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->whereNull('parent_id')),
                Rule::notIn([$category->id]),
            ],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'remove_image' => ['sometimes', 'boolean'],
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
            'parent_id.not_in' => '不可將分類設為自己的子分類。',
            'sort_order.required' => '請填寫排序值。',
            'image.image' => '請上傳有效的圖片檔。',
            'image.mimes' => '圖片僅支援 JPEG、PNG、WebP。',
            'image.max' => '圖片大小不可超過 2MB。',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'remove_image' => $this->boolean('remove_image'),
            'parent_id' => $this->filled('parent_id') ? $this->input('parent_id') : null,
            'slug' => filled($this->input('slug')) ? trim((string) $this->input('slug')) : null,
        ]);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var Category $category */
            $category = $this->route('category');

            if ($this->filled('parent_id') && $category->children()->exists()) {
                $validator->errors()->add('parent_id', '已有子分類的主分類不可改為子分類。');
            }
        });
    }
}
