<?php

namespace App\Http\Middleware;

use App\Services\LocaleService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function __construct(private LocaleService $locales) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $code = $this->locales->resolveFromRequest($request);
        $locale = $this->locales->apply($code);

        if ($request->session()->get(LocaleService::SESSION_KEY) !== $locale->code) {
            $this->locales->remember($request, $locale->code);
        }

        $request->attributes->set('app_locale', $locale->code);

        return $next($request);
    }
}
