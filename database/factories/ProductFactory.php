<?php

namespace Database\Factories;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'base_price_twd' => fake()->numberBetween(100, 2000),
            'status' => ProductStatus::Draft,
            'sort_order' => 0,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProductStatus::Active,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProductStatus::Archived,
        ]);
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Product $product): void {
            if ($product->translations()->exists()) {
                return;
            }

            $product->translations()->create([
                'locale' => 'zh-TW',
                'name' => '商品 '.$product->id,
                'short_description' => null,
                'description' => null,
            ]);
        });
    }
}
