<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdjustProductStockRequest extends FormRequest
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
            'change_qty' => ['required', 'integer', 'not_in:0', 'min:-999999', 'max:999999'],
            'note' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'change_qty.required' => '請填寫調整數量。',
            'change_qty.not_in' => '調整數量不可為 0。',
            'note.required' => '請填寫庫存調整原因。',
        ];
    }
}
