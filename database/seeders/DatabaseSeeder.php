<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@krunalshoes.test'],
            [
                'name' => 'Admin',
                'phone' => '9876543210',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'is_active' => true,
            ],
        );
        Admin::updateOrCreate(
            ['user_id' => $admin->id],
            ['role' => 'administrator', 'is_active' => true],
        );

        User::updateOrCreate(
            ['email' => 'customer@krunalshoes.test'],
            [
                'name' => 'Demo Customer',
                'phone' => '9876543211',
                'password' => Hash::make('Customer@123'),
                'role' => 'customer',
                'is_active' => true,
            ],
        );

        $categoryData = [
            ['Men Running Shoes', 'men'],
            ['Men Sneakers', 'men'],
            ['Men Casual Shoes', 'men'],
            ['Men Formal Shoes', 'men'],
            ['Women Heels', 'women'],
            ['Women Sneakers', 'women'],
            ['Women Flats', 'women'],
            ['Kids Sports Shoes', 'kids'],
            ['Kids Casual Shoes', 'kids'],
            ['Kids School Shoes', 'kids'],
        ];

        foreach ($categoryData as [$name, $gender]) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'gender' => $gender, 'is_active' => true],
            );
        }

        $products = [
            ['Velocity Runner', 'men', 'Running Shoes', 'Nike', 3499, 7490],
            ['Urban Street Sneaker', 'men', 'Sneakers', 'Adidas', 2999, 6499],
            ['Classic Leather Oxford', 'men', 'Formal Shoes', 'Lee Cooper', 2799, 5599],
            ['Canyon Trail Boot', 'men', 'Casual Shoes', 'Woodland', 4499, 8999],
            ['Nova Court Sneaker', 'women', 'Sneakers', 'Puma', 2499, 5299],
            ['Blush Block Heel', 'women', 'Heels', 'Catwalk', 1899, 3999],
            ['Everyday Comfort Flat', 'women', 'Flats', 'Metro', 1599, 3299],
            ['Junior Sprint', 'kids', 'Sports Shoes', 'Skechers', 1299, 2799],
            ['Little Explorer', 'kids', 'Casual Shoes', 'Bata', 999, 2199],
            ['Scholar Classic', 'kids', 'School Shoes', 'Action', 1199, 2499],
            ['Cloud Foam Runner', 'unisex', 'Running Shoes', 'Krunal', 3199, 6999],
            ['Retro Low Top', 'unisex', 'Sneakers', 'Krunal', 2299, 4999],
        ];

        foreach ($products as $index => [$name, $gender, $categoryName, $brand, $purchase, $selling]) {
            $categoryGender = $gender === 'unisex' ? 'men' : $gender;
            $category = Category::query()
                ->where('gender', $categoryGender)
                ->where('name', 'like', "%{$categoryName}%")
                ->first();
            if (! $category) {
                continue;
            }

            Product::updateOrCreate(
                ['sku' => 'KS-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT)],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'brand' => $brand,
                    'gender' => $gender,
                    'image' => 'images/products/'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT).'.jpg',
                    'description' => 'Premium footwear engineered for comfort, grip and everyday style.',
                    'short_description' => 'Lightweight, durable and made for all-day comfort.',
                    'purchase_price' => $purchase,
                    'selling_price' => $selling,
                    'discount_percentage' => 10 + ($index % 4) * 5,
                    'stock' => 20 + ($index * 3),
                    'weight' => 450,
                    'material' => 'Mesh and synthetic leather',
                    'sole_type' => 'Rubber',
                    'colors' => ['Black', 'White', 'Navy', 'Orange'],
                    'sizes' => $gender === 'kids' ? ['1', '2', '3', '4', '5'] : ['6', '7', '8', '9', '10', '11'],
                    'is_active' => true,
                    'is_featured' => $index < 8,
                    'is_new_arrival' => $index >= 8,
                    'is_best_seller' => $index % 3 === 0,
                ],
            );
        }

        Category::query()
            ->whereIn('slug', [
                'men-running',
                'men-casual',
                'men-formal',
                'kids-sports',
                'kids-casual',
                'kids-school',
            ])
            ->whereDoesntHave('products')
            ->delete();

        foreach ([
            ['WELCOME10', 'percentage', 10, 500, 500, null],
            ['RUN20', 'percentage', 20, 1500, 1000, null],
            ['KIDS15', 'percentage', 15, 500, 500, null],
            ['FESTIVE25', 'percentage', 25, 2000, 1500, null],
            ['FREESHIP', 'fixed', 79, 999, 79, null],
        ] as [$code, $type, $value, $minimum, $maximum, $expires]) {
            Coupon::updateOrCreate(
                ['code' => $code],
                [
                    'type' => $type,
                    'value' => $value,
                    'minimum_order_amount' => $minimum,
                    'maximum_discount' => $maximum,
                    'expires_at' => $expires,
                    'is_active' => true,
                ],
            );
        }
    }
}
