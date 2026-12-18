<?php

namespace App\Http\Requests\Admin;

use App\Models\Locale;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateLocaleRequest extends FormRequest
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
            'name.required' => __('admin.locales.validation.name_required'),
            'native_name.required' => __('admin.locales.validation.native_required'),
            'short_label.required' => __('admin.locales.validation.short_required'),
            'sort_order.required' => __('admin.locales.validation.sort_required'),
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'is_content_required' => $this->boolean('is_content_required'),
        ]);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var Locale $locale */
            $locale = $this->route('locale');
            $nextActive = $this->boolean('is_active');

            if ($locale->is_default && ! $nextActive) {
                $validator->errors()->add('is_active', __('admin.locales.cannot_disable_default'));
            }

            if (
                $locale->is_active
                && ! $nextActive
                && ! Locale::query()->active()->whereKeyNot($locale->id)->exists()
            ) {
                $validator->errors()->add('is_active', __('admin.locales.need_one_active'));
            }
        });
    }
}
