<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $categories = Category::query()
            ->with(['translations', 'parent.translations', 'children'])
            ->withCount([
                'products',
                'children',
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('slug', 'like', "%{$search}%")
                        ->orWhereHas('translations', function ($query) use ($search): void {
                            $query->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.categories.index', [
            'categories' => $categories,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'parentOptions' => $this->parentOptions(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $imagePath = $this->storeUploadedImage($request->file('image'));

        try {
            $category = DB::transaction(function () use ($request, $imagePath): Category {
                $category = Category::query()->create([
                    'parent_id' => $request->validated('parent_id'),
                    'slug' => $this->resolveSlug(
                        $request->validated('slug'),
                        $request->input('translations.zh-TW.name'),
                    ),
                    'sort_order' => $request->integer('sort_order'),
                    'is_active' => $request->boolean('is_active'),
                    'image_path' => $imagePath,
                ]);

                $this->syncTranslations($category, $request->input('translations', []));

                return $category;
            });
        } catch (\Throwable $exception) {
            $this->deleteStoredPath($imagePath);

            throw $exception;
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('status', "已新增分類「{$category->translatedName()}」。");
    }

    public function edit(Category $category): View
    {
        $category->load('translations');

        return view('admin.categories.edit', [
            'category' => $category,
            'parentOptions' => $this->parentOptions($category->id),
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $previousPath = $category->image_path;
        $uploadedPath = $this->storeUploadedImage($request->file('image'));
        $shouldRemove = $request->boolean('remove_image') && $uploadedPath === null;

        $nextPath = $previousPath;
        if ($uploadedPath !== null) {
            $nextPath = $uploadedPath;
        } elseif ($shouldRemove) {
            $nextPath = null;
        }

        try {
            DB::transaction(function () use ($request, $category, $nextPath): void {
                $category->update([
                    'parent_id' => $request->validated('parent_id'),
                    'slug' => $this->resolveSlug(
                        $request->validated('slug'),
                        $request->input('translations.zh-TW.name'),
                        $category,
                    ),
                    'sort_order' => $request->integer('sort_order'),
                    'is_active' => $request->boolean('is_active'),
                    'image_path' => $nextPath,
                ]);

                $this->syncTranslations($category, $request->input('translations', []));
            });
        } catch (\Throwable $exception) {
            $this->deleteStoredPath($uploadedPath);

            throw $exception;
        }

        if ($uploadedPath !== null || $shouldRemove) {
            $this->deleteStoredPath($previousPath);
        }

        $category->refresh()->load('translations');

        return redirect()
            ->route('admin.categories.index')
            ->with('status', "已更新分類「{$category->translatedName()}」。");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return back()->with('error', '此分類底下仍有子分類，請先刪除或移動子分類後再刪除。');
        }

        if ($category->hasProductsIncludingTrashed()) {
            return back()->with('error', '此分類底下仍有關聯商品，無法刪除。請先將商品移至其他分類或刪除商品。');
        }

        $name = $category->loadMissing('translations')->translatedName();
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('status', "已刪除分類「{$name}」。");
    }

    public function toggleActive(Category $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);
        $category->loadMissing('translations');

        return back()->with(
            'status',
            $category->is_active
                ? "已啟用分類「{$category->translatedName()}」。"
                : "已停用分類「{$category->translatedName()}」。",
        );
    }

    /**
     * @return array<int, string>
     */
    private function parentOptions(?int $excludeId = null): array
    {
        return Category::query()
            ->roots()
            ->with('translations')
            ->when($excludeId !== null, fn ($query) => $query->whereKeyNot($excludeId))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->mapWithKeys(fn (Category $category): array => [
                $category->id => $category->translatedName(),
            ])
            ->all();
    }

    /**
     * @param  array<string, array{name?: string|null, description?: string|null}>  $translations
     */
    private function syncTranslations(Category $category, array $translations): void
    {
        foreach (['zh-TW', 'zh-CN'] as $locale) {
            $payload = $translations[$locale] ?? [];
            $name = trim((string) ($payload['name'] ?? ''));
            $description = isset($payload['description']) ? trim((string) $payload['description']) : null;

            if ($locale === 'zh-CN' && $name === '' && blank($description)) {
                $category->translations()->where('locale', $locale)->delete();

                continue;
            }

            if ($name === '') {
                continue;
            }

            $category->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'name' => $name,
                    'description' => $description !== '' ? $description : null,
                ],
            );
        }
    }

    private function resolveSlug(?string $slug, ?string $fallbackName, ?Category $category = null): string
    {
        $resolved = filled($slug) ? Str::lower($slug) : Str::slug((string) $fallbackName);

        if ($resolved === '') {
            $resolved = 'category-'.Str::lower(Str::random(6));
        }

        $base = $resolved;
        $suffix = 1;

        while (
            Category::query()
                ->where('slug', $resolved)
                ->when($category !== null, fn ($query) => $query->whereKeyNot($category->id))
                ->exists()
        ) {
            $resolved = $base.'-'.$suffix;
            $suffix++;
        }

        return $resolved;
    }

    private function storeUploadedImage(?UploadedFile $file): ?string
    {
        if ($file === null) {
            return null;
        }

        return $file->store(Category::IMAGE_DIRECTORY, Category::IMAGE_DISK);
    }

    private function deleteStoredPath(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        Storage::disk(Category::IMAGE_DISK)->delete($path);
    }
}
