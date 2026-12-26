<?php

use App\Models\Category;
use App\Models\Product;

it('filters products by category and sorts the matching results by price', function () {
    $category = Category::create([
        'name' => 'Men Running Shoes',
        'slug' => 'men-running-shoes',
        'gender' => 'men',
    ]);
    $otherCategory = Category::create([
        'name' => 'Women Flats',
        'slug' => 'women-flats',
        'gender' => 'women',
    ]);
    Product::create([
        'category_id' => $category->id,
        'name' => 'Runner Premium',
        'slug' => 'runner-premium',
        'sku' => 'TEST-002',
        'selling_price' => 2000,
        'stock' => 4,
    ]);
    Product::create([
        'category_id' => $category->id,
        'name' => 'Runner Classic',
        'slug' => 'runner-classic',
        'sku' => 'TEST-001',
        'selling_price' => 1000,
        'stock' => 4,
    ]);
    Product::create([
        'category_id' => $otherCategory->id,
        'name' => 'Flat Shoe',
        'slug' => 'flat-shoe',
        'sku' => 'TEST-003',
        'selling_price' => 500,
        'stock' => 4,
    ]);

    $response = $this->get('/shop?category=men-running-shoes&sort=price_low');

    $response->assertOk();
    $response->assertSeeInOrder(['Runner Classic', 'Runner Premium']);
    $response->assertDontSee('Flat Shoe');
});
