<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'email_verified_at' => now(),
                'role' => User::ROLE_ADMIN,
            ]
        );

        // Create manager user
        User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Manager User',
                'email' => 'manager@example.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'email_verified_at' => now(),
                'role' => User::ROLE_MANAGER,
            ]
        );

        // Create staff user
        User::firstOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Staff User',
                'email' => 'staff@example.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'email_verified_at' => now(),
                'role' => User::ROLE_STAFF,
            ]
        );

        // Create customer user
        User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Customer User',
                'email' => 'customer@example.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'email_verified_at' => now(),
                'role' => User::ROLE_CUSTOMER,
            ]
        );

        // Create additional customer users (only if we don't have enough)
        $existingUsersCount = User::count();
        if ($existingUsersCount < 10) {
            User::factory(10 - $existingUsersCount)->create([
                'role' => User::ROLE_CUSTOMER,
            ]);
        }

        // Seed categories first (products depend on categories)
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            ShippingMethodSeeder::class,
            CouponSeeder::class,
        ]);
    }
}
