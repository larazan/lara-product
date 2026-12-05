<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Company;
use App\Models\Country;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Ambil data relasi yang tersedia
        $categories = Category::all()->keyBy('slug');
        $brands = Brand::all()->keyBy('slug');
        $companies = Company::all();
        $countries = Country::all();
        $users = User::all();

        $products = [
            [
                'category' => 3,
                'brand' => 1,
                'company' => 1,
                'name' => 'iPhone 17 Pro Max',
                'model_number' => 'A3257',
                'description' => 'Apple iPhone 17 Pro Max featuring advanced camera technology, powerful performance, and premium design.',
                'year' => 2025,
                'meta_title' => 'Apple iPhone 17 Pro Max Specifications',
                'meta_description' => 'Explore Apple iPhone 17 Pro Max specifications, features, design, camera, performance, and battery.',
                'metadata' => [
                    'product_type' => 'smartphone',
                    'series' => 'iPhone 17',
                    'release_status' => 'released',
                ],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category' => 3,
                'brand' => 2,
                'company' => 2,
                'name' => 'Samsung Galaxy S25 Ultra',
                'model_number' => 'SM-S938B',
                'description' => 'Samsung Galaxy S25 Ultra flagship smartphone with advanced camera, S Pen, and Galaxy AI features.',
                'year' => 2025,
                'meta_title' => 'Samsung Galaxy S25 Ultra Specifications',
                'meta_description' => 'Explore Samsung Galaxy S25 Ultra specifications, features, camera, display, and performance.',
                'metadata' => [
                    'product_type' => 'smartphone',
                    'series' => 'Galaxy S',
                    'release_status' => 'released',
                ],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category' => 3,
                'brand' => 3,
                'company' => 3,
                'name' => 'Xiaomi 15 Ultra',
                'model_number' => '25010PN30G',
                'description' => 'Xiaomi 15 Ultra flagship smartphone focused on photography and high-end performance.',
                'year' => 2025,
                'meta_title' => 'Xiaomi 15 Ultra Specifications',
                'meta_description' => 'Explore Xiaomi 15 Ultra specifications, camera system, display, and performance.',
                'metadata' => [
                    'product_type' => 'smartphone',
                    'series' => 'Xiaomi 15',
                    'release_status' => 'released',
                ],
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category' => 3,
                'brand' => 9,
                'company' => 7,
                'name' => 'Google Pixel 10 Pro',
                'model_number' => 'Pixel 10 Pro',
                'description' => 'Google Pixel 10 Pro smartphone featuring Google AI and advanced computational photography.',
                'year' => 2025,
                'meta_title' => 'Google Pixel 10 Pro Specifications',
                'meta_description' => 'Explore Google Pixel 10 Pro specifications, camera, AI features, and performance.',
                'metadata' => [
                    'product_type' => 'smartphone',
                    'series' => 'Pixel 10',
                    'release_status' => 'released',
                ],
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($products as $item) {

            Product::withTrashed()->updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'user_id' => $users->first()?->id,
                    'category_id' => $item['category'],
                    'brand_id' => $item['brand'],
                    'company_id' => $item['company'],
                    'country_id' => 10,
                    'name' => $item['name'],
                    'model_number' => $item['model_number'],
                    'description' => $item['description'],
                    'year' => $item['year'],
                    'meta_title' => $item['meta_title'],
                    'meta_description' => $item['meta_description'],
                    'metadata' => $item['metadata'],
                    'is_featured' => $item['is_featured'],
                    'is_active' => $item['is_active'],
                    'published_at' => now(),
                    'deleted_at' => null,
                ]
            );
        }
    }
}
