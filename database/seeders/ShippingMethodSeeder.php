<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ShippingMethod::firstOrCreate(
            ['code' => 'STANDARD'],
            [
                'name' => 'Standard Shipping',
                'description' => 'Standard shipping with 5-7 business days delivery',
                'type' => 'flat_rate',
                'cost' => 10.00,
                'estimated_days' => 5,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        ShippingMethod::firstOrCreate(
            ['code' => 'EXPRESS'],
            [
                'name' => 'Express Shipping',
                'description' => 'Express shipping with 2-3 business days delivery',
                'type' => 'flat_rate',
                'cost' => 25.00,
                'estimated_days' => 2,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        ShippingMethod::firstOrCreate(
            ['code' => 'FREE'],
            [
                'name' => 'Free Shipping',
                'description' => 'Free shipping for orders over $100',
                'type' => 'free',
                'cost' => 0,
                'minimum_order_amount' => 100.00,
                'estimated_days' => 7,
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        ShippingMethod::firstOrCreate(
            ['code' => 'NEXT_DAY'],
            [
                'name' => 'Next Day Delivery',
                'description' => 'Next business day delivery',
                'type' => 'flat_rate',
                'cost' => 50.00,
                'estimated_days' => 1,
                'is_active' => true,
                'sort_order' => 4,
            ]
        );
    }
}
