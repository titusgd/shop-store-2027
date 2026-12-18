<?php

namespace App\Models;

use App\Services\LocaleService;
use Database\Factories\LocaleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'code',
    'laravel_locale',
    'name',
    'native_name',
    'short_label',
    'is_default',
    'is_active',
    'is_content_required',
    'sort_order',
])]
class Locale extends Model
{
    /** @use HasFactory<LocaleFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'is_content_required' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => LocaleService::forgetCache());
        static::deleted(fn () => LocaleService::forgetCache());
    }

    /**
     * @param  Builder<Locale>  $query
     * @return Builder<Locale>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<Locale>  $query
     * @return Builder<Locale>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
