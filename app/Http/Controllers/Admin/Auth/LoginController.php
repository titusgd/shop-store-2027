<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('admin.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => '請輸入 Email。',
            'email.email' => 'Email 格式不正確。',
            'password.required' => '請輸入密碼。',
        ]);

        $admin = Admin::query()->where('email', $credentials['email'])->first();

        if ($admin !== null && ! $admin->is_active) {
            throw ValidationException::withMessages([
                'email' => '此管理者帳號已停用，請聯繫超級管理者。',
            ]);
        }

        if (! Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email 或密碼不正確。',
            ]);
        }

        $request->session()->regenerate();

        /** @var Admin $authenticated */
        $authenticated = Auth::guard('admin')->user();
        $authenticated->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        // Keep the front-office web guard session intact when logging out of admin.
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
