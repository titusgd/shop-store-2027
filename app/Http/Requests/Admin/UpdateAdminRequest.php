<?php

namespace App\Http\Requests\Admin;

use App\Enums\AdminRole;
use App\Models\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Admin|null $actor */
        $actor = $this->user('admin');
        /** @var Admin $admin */
        $admin = $this->route('admin');

        return $actor !== null && $actor->can('update', $admin);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Admin $admin */
        $admin = $this->route('admin');

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],
            'password' => ['nullable', 'confirmed', Password::defaults()],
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

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var Admin $admin */
            $admin = $this->route('admin');
            /** @var Admin $actor */
            $actor = $this->user('admin');

            $nextRole = AdminRole::from((string) $this->input('role'));
            $nextActive = $this->boolean('is_active');

            if ($actor->is($admin) && ! $nextActive) {
                $validator->errors()->add('is_active', '無法停用目前登入中的帳號。');
            }

            if ($this->wouldRemoveLastActiveSuperAdmin($admin, $nextRole, $nextActive)) {
                $validator->errors()->add(
                    'role',
                    '系統至少需保留一位啟用中的超級管理者。',
                );
            }
        });
    }

    private function wouldRemoveLastActiveSuperAdmin(Admin $admin, AdminRole $nextRole, bool $nextActive): bool
    {
        $currentlyProtects = $admin->isSuperAdmin() && $admin->is_active;
        $willProtect = $nextRole === AdminRole::SuperAdmin && $nextActive;

        if (! $currentlyProtects || $willProtect) {
            return false;
        }

        return ! Admin::query()
            ->where('role', AdminRole::SuperAdmin)
            ->where('is_active', true)
            ->whereKeyNot($admin->id)
            ->exists();
    }
}
