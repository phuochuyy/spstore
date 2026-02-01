<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /** Path to placeholder image in storage (relative to disk root). */
    public const PLACEHOLDER_PATH = 'products/placeholder.svg';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->ensurePlaceholderExists();

        // Get all categories (both main and sub-categories)
        $allCategories = Category::all();
        $subCategories = Category::whereNotNull('parent_id')->get();

        // Only create products if categories exist and don't have many products yet
        if ($subCategories->isEmpty() && $allCategories->isEmpty()) {
            return; // No categories to seed products for
        }

        // Create products for each sub-category (only if category doesn't have products)
        foreach ($subCategories as $category) {
            $existingProductsCount = Product::where('category_id', $category->id)->count();
            if ($existingProductsCount < 3) {
                // Create 3-8 products per sub-category
                Product::factory(rand(3, 8))
                    ->for($category)
                    ->create()
                    ->each(function ($product) {
                        // Create product images only if doesn't exist
                        ProductImage::firstOrCreate(
                            [
                                'product_id' => $product->id,
                                'is_primary' => true,
                            ],
                            [
                                'image_path' => self::PLACEHOLDER_PATH,
                                'sort_order' => 0,
                            ]
                        );
                    });
            }
        }

        // Create some featured products (only if we don't have enough)
        $featuredCount = Product::where('featured', true)->count();
        if ($featuredCount < 10 && $allCategories->isNotEmpty()) {
            Product::factory(10 - $featuredCount)
                ->featured()
                ->for($allCategories->random())
                ->create()
                ->each(function ($product) {
                    ProductImage::firstOrCreate(
                        [
                            'product_id' => $product->id,
                            'is_primary' => true,
                        ],
                        [
                            'image_path' => self::PLACEHOLDER_PATH,
                            'sort_order' => 0,
                        ]
                    );
                });
        }

        // Create some products on sale (only if we don't have enough)
        $saleCount = Product::whereNotNull('sale_price')->count();
        if ($saleCount < 15 && $allCategories->isNotEmpty()) {
            Product::factory(15 - $saleCount)
                ->onSale()
                ->for($allCategories->random())
                ->create()
                ->each(function ($product) {
                    ProductImage::firstOrCreate(
                        [
                            'product_id' => $product->id,
                            'is_primary' => true,
                        ],
                        [
                            'image_path' => self::PLACEHOLDER_PATH,
                            'sort_order' => 0,
                        ]
                    );
                });
        }

        // Create some products directly under main categories (if needed)
        $mainCategories = Category::whereNull('parent_id')->get();
        foreach ($mainCategories as $category) {
            $subCount = Category::where('parent_id', $category->id)->count();
            if ($subCount === 0) {
                $existingProductsCount = Product::where('category_id', $category->id)->count();
                if ($existingProductsCount < 5) {
                    // If no sub-categories, create products directly
                    Product::factory(rand(5, 10))
                        ->for($category)
                        ->create()
                        ->each(function ($product) {
                            ProductImage::firstOrCreate(
                                [
                                    'product_id' => $product->id,
                                    'is_primary' => true,
                                ],
                                [
                                    'image_path' => self::PLACEHOLDER_PATH,
                                    'sort_order' => 0,
                                ]
                        );
                    });
                }
            }
        }
    }

    /**
     * Copy placeholder from public to storage so seeded products display an image.
     */
    private function ensurePlaceholderExists(): void
    {
        $disk = Storage::disk('public');
        if ($disk->exists(self::PLACEHOLDER_PATH)) {
            return;
        }
        $source = public_path('images/placeholder.svg');
        if (!is_file($source)) {
            return;
        }
        $disk->put(self::PLACEHOLDER_PATH, file_get_contents($source));
    }
}
