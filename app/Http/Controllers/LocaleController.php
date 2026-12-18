<?php

namespace App\Http\Controllers;

use App\Services\LocaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request, LocaleService $locales, string $locale): RedirectResponse
    {
        abort_unless($locales->isSupported($locale), 404);

        $locales->remember($request, $locale);
        $locales->apply($locale);

        $redirectTo = $this->resolveRedirectTarget($request);

        return redirect()
            ->to($redirectTo)
            ->withCookie(cookie(
                LocaleService::COOKIE_KEY,
                $locale,
                60 * 24 * 365,
                '/',
                null,
                null,
                true,
                false,
                'lax',
            ));
    }

    private function resolveRedirectTarget(Request $request): string
    {
        $fallback = $request->is('admin') || $request->is('admin/*')
            ? route('admin.dashboard')
            : route('home');

        $candidate = $request->query('redirect');

        if (! is_string($candidate) || $candidate === '') {
            $candidate = url()->previous($fallback);
        }

        if (! $this->isSafeInternalRedirect($request, $candidate)) {
            return $fallback;
        }

        // Never bounce back onto the switch endpoint itself.
        if (str_contains(parse_url($candidate, PHP_URL_PATH) ?? '', '/locale/')) {
            return $fallback;
        }

        return $candidate;
    }

    private function isSafeInternalRedirect(Request $request, string $url): bool
    {
        if (str_starts_with($url, '/')) {
            return ! str_starts_with($url, '//');
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        return str_starts_with(rtrim($url, '/'), rtrim($request->root(), '/'));
    }
}
