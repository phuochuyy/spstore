<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Percentage discount coupon
        Coupon::firstOrCreate(
            ['code' => 'WELCOME10'],
            [
                'name' => 'Welcome Discount',
                'description' => '10% off on your first order',
                'type' => 'percentage',
                'value' => 10,
                'minimum_amount' => 50.00,
                'maximum_discount' => 50.00,
                'usage_limit' => 1000,
                'usage_limit_per_user' => 1,
                'used_count' => 0,
                'starts_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addMonths(3),
                'is_active' => true,
            ]
        );

        // Fixed amount coupon
        Coupon::firstOrCreate(
            ['code' => 'SAVE20'],
            [
                'name' => 'Save $20',
                'description' => 'Get $20 off on orders over $100',
                'type' => 'fixed',
                'value' => 20.00,
                'minimum_amount' => 100.00,
                'maximum_discount' => null,
                'usage_limit' => 500,
                'usage_limit_per_user' => 3,
                'used_count' => 0,
                'starts_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addMonths(6),
                'is_active' => true,
            ]
        );

        // Big discount coupon
        Coupon::firstOrCreate(
            ['code' => 'SUMMER25'],
            [
                'name' => 'Summer Sale',
                'description' => '25% off on all items',
                'type' => 'percentage',
                'value' => 25,
                'minimum_amount' => 75.00,
                'maximum_discount' => 100.00,
                'usage_limit' => 200,
                'usage_limit_per_user' => 2,
                'used_count' => 0,
                'starts_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addMonths(2),
                'is_active' => true,
            ]
        );

        // Free shipping coupon
        Coupon::firstOrCreate(
            ['code' => 'FREESHIP'],
            [
                'name' => 'Free Shipping',
                'description' => 'Free shipping on any order',
                'type' => 'fixed',
                'value' => 0,
                'minimum_amount' => 0,
                'maximum_discount' => null,
                'usage_limit' => null,
                'usage_limit_per_user' => 5,
                'used_count' => 0,
                'starts_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addYear(),
                'is_active' => true,
            ]
        );
    }
}
