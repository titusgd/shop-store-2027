<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
        /** @var Product $product */
        $product = $this->route('product');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                'alpha_dash',
                Rule::unique('products', 'slug')->ignore($product->id),
            ],
            'status' => ['required', Rule::enum(ProductStatus::class)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'has_variants' => ['sometimes', 'boolean'],
            'translations.zh-TW.name' => ['required', 'string', 'max:160'],
            'translations.zh-TW.short_description' => ['nullable', 'string', 'max:500'],
            'translations.zh-TW.description' => ['nullable', 'string', 'max:20000'],
            'translations.zh-CN.name' => ['nullable', 'string', 'max:160'],
            'translations.zh-CN.short_description' => ['nullable', 'string', 'max:500'],
            'translations.zh-CN.description' => ['nullable', 'string', 'max:20000'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'remove_image_ids' => ['nullable', 'array'],
            'remove_image_ids.*' => ['integer', Rule::exists('product_images', 'id')->where('product_id', $product->id)],
            'primary_image_id' => ['nullable', 'integer', Rule::exists('product_images', 'id')->where('product_id', $product->id)],
            'sku.sku_code' => [
                'required_without:skus',
                'nullable',
                'string',
                'max:64',
                'alpha_dash',
                Rule::unique('product_skus', 'sku_code')->ignore($this->input('sku.id')),
            ],
            'sku.id' => ['nullable', 'integer', Rule::exists('product_skus', 'id')->where('product_id', $product->id)],
            'sku.price_twd' => ['required_without:skus', 'nullable', 'numeric', 'min:0', 'max:9999999'],
            'sku.weight_grams' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'sku.is_active' => ['sometimes', 'boolean'],
            'options' => ['nullable', 'array', 'max:2'],
            'options.*.name.zh-TW' => ['required_with:options', 'string', 'max:60'],
            'options.*.name.zh-CN' => ['nullable', 'string', 'max:60'],
            'options.*.values' => ['required_with:options', 'array', 'min:1'],
            'options.*.values.*.zh-TW' => ['required', 'string', 'max:60'],
            'options.*.values.*.zh-CN' => ['nullable', 'string', 'max:60'],
            'skus' => ['nullable', 'array', 'min:1'],
            'skus.*.id' => ['nullable', 'integer', Rule::exists('product_skus', 'id')->where('product_id', $product->id)],
            'skus.*.sku_code' => ['required', 'string', 'max:64', 'alpha_dash', 'distinct'],
            'skus.*.price_twd' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'skus.*.weight_grams' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'skus.*.is_active' => ['sometimes', 'boolean'],
            'skus.*.value_indexes' => ['nullable', 'array'],
            'skus.*.value_indexes.*' => ['integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => '請選擇商品分類。',
            'translations.zh-TW.name.required' => '請填寫繁體中文商品名稱。',
            'images.*.max' => '單張圖片不可超過 5MB。',
            'images.*.mimes' => '圖片僅支援 JPEG、PNG、WebP。',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'has_variants' => $this->boolean('has_variants'),
            'slug' => filled($this->input('slug')) ? trim((string) $this->input('slug')) : null,
            'sku' => array_merge($this->input('sku', []), [
                'is_active' => $this->boolean('sku.is_active', true),
            ]),
        ]);
    }
}
