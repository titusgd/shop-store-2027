<?php

namespace App\Http\Requests\Admin;

use App\Enums\AdminRole;
use App\Models\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Admin|null $actor */
        $actor = $this->user('admin');

        return $actor !== null && $actor->can('create', Admin::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::enum(AdminRole::class)],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => '請輸入姓名。',
            'email.required' => '請輸入 Email。',
            'email.email' => 'Email 格式不正確。',
            'email.unique' => '此 Email 已被使用。',
            'password.required' => '請輸入密碼。',
            'password.confirmed' => '兩次輸入的密碼不一致。',
            'role.required' => '請選擇角色。',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
