<?php

namespace App\Services;

use App\Models\Locale;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class LocaleService
{
    public const SESSION_KEY = 'app_locale';

    public const COOKIE_KEY = 'app_locale';

    /**
     * Cache stores plain attribute arrays only — never Eloquent models / Collections.
     */
    public const CACHE_KEY = 'locales.active.rows';

    /** @deprecated Legacy key that previously stored an Eloquent Collection. */
    public const LEGACY_CACHE_KEY = 'locales.active';

    /**
     * @return Collection<int, Locale>
     */
    public function activeLocales(): Collection
    {
        if (! Schema::hasTable('locales')) {
            return collect();
        }

        $rows = Cache::get(self::CACHE_KEY);

        // Empty arrays are intentionally treated as a miss: forever-caching [] after
        // migrate-before-seed (or a wiped table) would hide the locale switcher forever.
        if (! $this->isAttributeRowList($rows) || $rows === []) {
            Cache::forget(self::CACHE_KEY);
            Cache::forget(self::LEGACY_CACHE_KEY);

            $rows = Locale::query()
                ->active()
                ->ordered()
                ->get()
                ->map(fn (Locale $locale): array => $locale->getAttributes())
                ->values()
                ->all();

            if ($rows !== []) {
                Cache::forever(self::CACHE_KEY, $rows);
            }
        }

        return collect($rows)
            ->map(fn (array $attributes): Locale => $this->hydrateLocale($attributes))
            ->values();
    }

    /**
     * Locales shown as content translation tabs in admin editors.
     *
     * @return Collection<int, Locale>
     */
    public function contentLocales(): Collection
    {
        return $this->activeLocales();
    }

    public function defaultLocale(): Locale
    {
        $default = $this->activeLocales()->firstWhere('is_default', true)
            ?? $this->activeLocales()->first();

        if ($default === null && Schema::hasTable('locales')) {
            $default = Locale::query()->where('code', 'zh-TW')->first();
        }

        return $default ?? new Locale([
            'code' => 'zh-TW',
            'laravel_locale' => 'zh_TW',
            'name' => '繁體中文',
            'native_name' => '繁體中文',
            'short_label' => '繁中',
            'is_default' => true,
            'is_active' => true,
            'is_content_required' => true,
            'sort_order' => 1,
        ]);
    }

    public function requiredContentLocaleCode(): string
    {
        $required = $this->activeLocales()->firstWhere('is_content_required', true);

        return $required?->code ?? $this->defaultLocale()->code;
    }

    public function isSupported(string $code): bool
    {
        return $this->activeLocales()->contains(fn (Locale $locale): bool => $locale->code === $code);
    }

    public function resolveFromRequest(Request $request): string
    {
        $candidates = [
            $request->query('locale'),
            $request->session()->get(self::SESSION_KEY),
            $request->cookie(self::COOKIE_KEY),
        ];

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && $this->isSupported($candidate)) {
                return $candidate;
            }
        }

        return $this->defaultLocale()->code;
    }

    public function apply(string $code): Locale
    {
        $locale = $this->activeLocales()->firstWhere('code', $code) ?? $this->defaultLocale();

        App::setLocale($locale->laravel_locale);

        return $locale;
    }

    public function remember(Request $request, string $code): void
    {
        if (! $this->isSupported($code)) {
            return;
        }

        $request->session()->put(self::SESSION_KEY, $code);
    }

    /**
     * Pick a translated attribute with fallback to the required / default locale.
     *
     * @param  Collection<int, object>|iterable<int, object>  $translations
     */
    public function pickTranslation(iterable $translations, string $locale, string $attribute = 'name'): mixed
    {
        $items = collect($translations);
        $preferred = $items->firstWhere('locale', $locale);
        $value = $preferred?->{$attribute} ?? null;

        if (filled($value)) {
            return $value;
        }

        $fallbackCode = $this->requiredContentLocaleCode();
        $fallback = $items->firstWhere('locale', $fallbackCode);

        return $fallback?->{$attribute};
    }

    public static function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::LEGACY_CACHE_KEY);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function hydrateLocale(array $attributes): Locale
    {
        $locale = new Locale;
        $locale->forceFill($attributes);
        $locale->exists = isset($attributes['id']);

        return $locale;
    }

    private function isAttributeRowList(mixed $rows): bool
    {
        if (! is_array($rows)) {
            return false;
        }

        foreach ($rows as $row) {
            if (! is_array($row) || ! isset($row['code'], $row['laravel_locale'])) {
                return false;
            }
        }

        return true;
    }
}
