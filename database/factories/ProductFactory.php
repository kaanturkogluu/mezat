<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\StockStatus;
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
        $name = ucfirst(fake()->words(3, true));
        $code = strtoupper(fake()->lexify('???')).'-'.fake()->unique()->numberBetween(100, 999);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name.'-'.$code),
            'code' => $code,
            'material' => fake()->randomElement(['Ateş Kehribar', 'Kuka Ağacı', 'Oltu Taşı', 'Şam Çeliği', 'N690 Çelik']),
            'dimensions' => '9 × 11 mm',
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(1500, 9500),
            'show_price' => true,
            'stock_status' => StockStatus::InStock,
            'is_featured' => false,
            'is_new' => false,
            'is_legal_collector_item' => false,
            'sort_order' => 0,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (): array => ['is_featured' => true]);
    }

    public function newArrival(): static
    {
        return $this->state(fn (): array => ['is_new' => true]);
    }

    public function hiddenPrice(): static
    {
        return $this->state(fn (): array => ['show_price' => false]);
    }

    public function reserved(): static
    {
        return $this->state(fn (): array => ['stock_status' => StockStatus::Reserved]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (): array => ['stock_status' => StockStatus::OutOfStock]);
    }
}
