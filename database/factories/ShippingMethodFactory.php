<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ShippingMethod>
 */
class ShippingMethodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['flat_rate', 'free', 'weight_based', 'price_based'];
        $type = fake()->randomElement($types);
        
        return [
            'name' => fake()->words(2, true),
            'code' => strtoupper(fake()->unique()->lexify('SHIP-???')),
            'description' => fake()->sentence(),
            'type' => $type,
            'cost' => $type === 'free' ? 0 : fake()->randomFloat(2, 5, 50),
            'minimum_order_amount' => $type === 'free' ? fake()->randomFloat(2, 100, 500) : null,
            'estimated_days' => fake()->numberBetween(1, 7),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
