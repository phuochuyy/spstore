<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sportProducts = [
            'Pro Training Shoes', 'Elite Sports Jersey', 'Performance Shorts',
            'Athletic T-Shirt', 'Sports Cap', 'Training Gloves',
            'Sports Bag', 'Water Bottle', 'Resistance Band',
            'Yoga Mat', 'Dumbbell Set', 'Jump Rope',
            'Sports Watch', 'Compression Socks', 'Athletic Socks'
        ];

        $brands = [
            'Nike', 'Adidas', 'Puma', 'Under Armour', 'Reebok',
            'New Balance', 'ASICS', 'Fila', 'Champion', 'Wilson'
        ];

        $name = fake()->randomElement($sportProducts) . ' ' . fake()->words(1, true);
        $price = fake()->randomFloat(2, 15, 500);
        $hasSale = fake()->boolean(30); // 30% chance of having sale price
        
        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(1000, 9999),
            'description' => fake()->paragraphs(2, true),
            'sku' => 'SP-' . strtoupper(Str::random(8)),
            'price' => $price,
            'sale_price' => $hasSale ? fake()->randomFloat(2, $price * 0.6, $price * 0.9) : null,
            'stock_quantity' => fake()->numberBetween(0, 200),
            'category_id' => Category::factory(),
            'brand' => fake()->randomElement($brands),
            'status' => true,
            'featured' => fake()->boolean(20), // 20% chance of being featured
            'meta_title' => fake()->sentence(),
            'meta_description' => fake()->paragraph(),
        ];
    }

    /**
     * Indicate that the product is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured' => true,
        ]);
    }

    /**
     * Indicate that the product is on sale.
     */
    public function onSale(): static
    {
        return $this->state(function (array $attributes) {
            $salePrice = $attributes['price'] * fake()->randomFloat(2, 0.6, 0.9);
            return [
                'sale_price' => round($salePrice, 2),
            ];
        });
    }

    /**
     * Indicate that the product is out of stock.
     */
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => 0,
        ]);
    }
}
