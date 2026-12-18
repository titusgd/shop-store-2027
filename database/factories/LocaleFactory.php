<?php

namespace Database\Factories;

use App\Models\Locale;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Locale>
 */
class LocaleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $region = strtoupper(fake()->unique()->lexify('??'));
        $code = 'xx-'.$region;

        return [
            'code' => $code,
            'laravel_locale' => str_replace('-', '_', $code),
            'name' => fake()->words(2, true),
            'native_name' => fake()->words(2, true),
            'short_label' => $region,
            'is_default' => false,
            'is_active' => true,
            'is_content_required' => false,
            'sort_order' => fake()->numberBetween(10, 100),
        ];
    }

    public function default(): static
    {
        return $this->state(fn (array $attributes) => [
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

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
