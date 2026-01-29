<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Main Sport Categories
        $football = Category::firstOrCreate(
            ['slug' => 'football'],
            [
                'name' => 'Football',
                'description' => 'Football equipment and accessories',
                'status' => true,
                'sort_order' => 1,
            ]
        );

        $basketball = Category::firstOrCreate(
            ['slug' => 'basketball'],
            [
                'name' => 'Basketball',
                'description' => 'Basketball equipment and gear',
                'status' => true,
                'sort_order' => 2,
            ]
        );

        $running = Category::firstOrCreate(
            ['slug' => 'running'],
            [
                'name' => 'Running',
                'description' => 'Running shoes, apparel and accessories',
                'status' => true,
                'sort_order' => 3,
            ]
        );

        $fitness = Category::firstOrCreate(
            ['slug' => 'fitness-training'],
            [
                'name' => 'Fitness & Training',
                'description' => 'Fitness equipment and training gear',
                'status' => true,
                'sort_order' => 4,
            ]
        );

        $outdoor = Category::firstOrCreate(
            ['slug' => 'outdoor-sports'],
            [
                'name' => 'Outdoor Sports',
                'description' => 'Outdoor sports equipment',
                'status' => true,
                'sort_order' => 5,
            ]
        );

        $swimming = Category::firstOrCreate(
            ['slug' => 'swimming'],
            [
                'name' => 'Swimming',
                'description' => 'Swimming gear and accessories',
                'status' => true,
                'sort_order' => 6,
            ]
        );

        // Sub-categories for Football
        Category::firstOrCreate(
            ['slug' => 'football-shoes'],
            [
                'name' => 'Football Shoes',
                'description' => 'Football boots and cleats',
                'parent_id' => $football->id,
                'status' => true,
                'sort_order' => 1,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'football-jerseys'],
            [
                'name' => 'Football Jerseys',
                'description' => 'Football jerseys and kits',
                'parent_id' => $football->id,
                'status' => true,
                'sort_order' => 2,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'football-accessories'],
            [
                'name' => 'Football Accessories',
                'description' => 'Shin guards, socks, and other accessories',
                'parent_id' => $football->id,
                'status' => true,
                'sort_order' => 3,
            ]
        );

        // Sub-categories for Basketball
        Category::firstOrCreate(
            ['slug' => 'basketball-shoes'],
            [
                'name' => 'Basketball Shoes',
                'description' => 'Basketball sneakers and shoes',
                'parent_id' => $basketball->id,
                'status' => true,
                'sort_order' => 1,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'basketball-jerseys'],
            [
                'name' => 'Basketball Jerseys',
                'description' => 'Basketball jerseys and uniforms',
                'parent_id' => $basketball->id,
                'status' => true,
                'sort_order' => 2,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'basketballs'],
            [
                'name' => 'Basketballs',
                'description' => 'Basketballs and equipment',
                'parent_id' => $basketball->id,
                'status' => true,
                'sort_order' => 3,
            ]
        );

        // Sub-categories for Running
        Category::firstOrCreate(
            ['slug' => 'running-shoes'],
            [
                'name' => 'Running Shoes',
                'description' => 'Running and jogging shoes',
                'parent_id' => $running->id,
                'status' => true,
                'sort_order' => 1,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'running-apparel'],
            [
                'name' => 'Running Apparel',
                'description' => 'Running clothes and gear',
                'parent_id' => $running->id,
                'status' => true,
                'sort_order' => 2,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'running-accessories'],
            [
                'name' => 'Running Accessories',
                'description' => 'Watches, belts, and running accessories',
                'parent_id' => $running->id,
                'status' => true,
                'sort_order' => 3,
            ]
        );

        // Sub-categories for Fitness & Training
        Category::firstOrCreate(
            ['slug' => 'weights-dumbbells'],
            [
                'name' => 'Weights & Dumbbells',
                'description' => 'Free weights and dumbbells',
                'parent_id' => $fitness->id,
                'status' => true,
                'sort_order' => 1,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'yoga-pilates'],
            [
                'name' => 'Yoga & Pilates',
                'description' => 'Yoga mats and Pilates equipment',
                'parent_id' => $fitness->id,
                'status' => true,
                'sort_order' => 2,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'training-equipment'],
            [
                'name' => 'Training Equipment',
                'description' => 'Resistance bands, kettlebells, and more',
                'parent_id' => $fitness->id,
                'status' => true,
                'sort_order' => 3,
            ]
        );

        // Sub-categories for Outdoor Sports
        Category::firstOrCreate(
            ['slug' => 'camping-hiking'],
            [
                'name' => 'Camping & Hiking',
                'description' => 'Camping and hiking gear',
                'parent_id' => $outdoor->id,
                'status' => true,
                'sort_order' => 1,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'cycling'],
            [
                'name' => 'Cycling',
                'description' => 'Bicycles and cycling accessories',
                'parent_id' => $outdoor->id,
                'status' => true,
                'sort_order' => 2,
            ]
        );

        // Sub-categories for Swimming
        Category::firstOrCreate(
            ['slug' => 'swimwear'],
            [
                'name' => 'Swimwear',
                'description' => 'Swimsuits and swimwear',
                'parent_id' => $swimming->id,
                'status' => true,
                'sort_order' => 1,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'swimming-accessories'],
            [
                'name' => 'Swimming Accessories',
                'description' => 'Goggles, caps, and swimming gear',
                'parent_id' => $swimming->id,
                'status' => true,
                'sort_order' => 2,
            ]
        );
    }
}
