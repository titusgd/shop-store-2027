<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductSku;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductSku>
 */
class ProductSkuFactory extends Factory
{
    protected $model = ProductSku::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'sku_code' => strtoupper(fake()->unique()->bothify('SKU-####??')),
            'price_twd' => fake()->numberBetween(100, 2000),
            'stock_qty' => fake()->numberBetween(0, 50),
            'weight_grams' => null,
            'image_path' => null,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
