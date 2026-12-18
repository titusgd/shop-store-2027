<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLocaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->isSuperAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:10', 'regex:/^[a-z]{2}(-[A-Z]{2})?$/', Rule::unique('locales', 'code')],
            'laravel_locale' => ['required', 'string', 'max:20', 'regex:/^[a-z]{2}(_[A-Z]{2})?$/'],
            'name' => ['required', 'string', 'max:80'],
            'native_name' => ['required', 'string', 'max:80'],
            'short_label' => ['required', 'string', 'max:20'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['sometimes', 'boolean'],
            'is_content_required' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => __('admin.locales.validation.code_required'),
            'code.regex' => __('admin.locales.validation.code_regex'),
            'code.unique' => __('admin.locales.validation.code_unique'),
            'laravel_locale.required' => __('admin.locales.validation.laravel_required'),
            'laravel_locale.regex' => __('admin.locales.validation.laravel_regex'),
            'name.required' => __('admin.locales.validation.name_required'),
            'native_name.required' => __('admin.locales.validation.native_required'),
            'short_label.required' => __('admin.locales.validation.short_required'),
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'is_content_required' => $this->boolean('is_content_required'),
            'code' => trim((string) $this->input('code')),
            'laravel_locale' => trim((string) $this->input('laravel_locale')),
        ]);
    }
}
