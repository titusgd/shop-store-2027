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

        $redirectTo = url()->previous(route('home'));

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
}
