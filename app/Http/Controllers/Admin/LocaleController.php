<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLocaleRequest;
use App\Http\Requests\Admin\UpdateLocaleRequest;
use App\Models\Locale;
use App\Services\LocaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LocaleController extends Controller
{
    public function index(): View
    {
        $locales = Locale::query()->ordered()->get();

        return view('admin.locales.index', [
            'locales' => $locales,
        ]);
    }

    public function create(): View
    {
        return view('admin.locales.create');
    }

    public function store(StoreLocaleRequest $request): RedirectResponse
    {
        $data = $request->safe()->only([
            'code',
            'laravel_locale',
            'name',
            'native_name',
            'short_label',
            'is_active',
            'is_content_required',
            'sort_order',
        ]);

        $data['is_default'] = false;

        Locale::query()->create($data);
        LocaleService::forgetCache();

        return redirect()
            ->route('admin.locales.index')
            ->with('status', __('admin.locales.created'));
    }

    public function edit(Locale $locale): View
    {
        return view('admin.locales.edit', [
            'locale' => $locale,
        ]);
    }

    public function update(UpdateLocaleRequest $request, Locale $locale): RedirectResponse
    {
        $data = $request->safe()->only([
            'name',
            'native_name',
            'short_label',
            'is_active',
            'is_content_required',
            'sort_order',
        ]);

        if ($locale->is_default) {
            $data['is_active'] = true;
        }

        $locale->update($data);
        LocaleService::forgetCache();

        return redirect()
            ->route('admin.locales.index')
            ->with('status', __('admin.locales.updated', ['name' => $locale->name]));
    }

    public function toggleActive(Locale $locale): RedirectResponse
    {
        if ($locale->is_default) {
            return back()->with('error', __('admin.locales.cannot_disable_default'));
        }

        if ($locale->is_active && Locale::query()->active()->whereKeyNot($locale->id)->doesntExist()) {
            return back()->with('error', __('admin.locales.need_one_active'));
        }

        $locale->update(['is_active' => ! $locale->is_active]);
        LocaleService::forgetCache();

        return back()->with(
            'status',
            $locale->is_active
                ? __('admin.locales.enabled', ['name' => $locale->name])
                : __('admin.locales.disabled', ['name' => $locale->name]),
        );
    }
}
