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
            'email.required' => __('admin.login.email_required'),
            'email.email' => __('admin.login.email_invalid'),
            'password.required' => __('admin.login.password_required'),
        ]);

        $admin = Admin::query()->where('email', $credentials['email'])->first();

        if ($admin !== null && ! $admin->is_active) {
            throw ValidationException::withMessages([
                'email' => __('admin.login.inactive'),
            ]);
        }

        if (! Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('admin.login.failed'),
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
