<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('refuses customer accounts from the admin panel', function () {
    $customer = User::factory()->create(['role' => 'customer']);

    $response = $this->actingAs($customer)->get('/admin');

    $response->assertForbidden();
});

it('shows the admin panel and creates products that appear in the shop', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    expect($administrator->is_active)->toBeTrue();
    expect($administrator->isAdmin())->toBeTrue();
    $category = Category::create([
        'name' => 'Women Sneakers',
        'slug' => 'women-sneakers',
        'gender' => 'women',
    ]);

    $this->actingAs($administrator)
        ->get('/admin/products')
        ->assertOk()
        ->assertSee('Admin central')
        ->assertSee('Add product');

    $response = $this->post('/admin/products', [
        'category_id' => $category->id,
        'name' => 'Women Test Sneaker',
        'sku' => 'WOMEN-TEST-1',
        'brand' => 'Krunal',
        'gender' => 'women',
        'color' => 'White',
        'size' => '6,7,8',
        'selling_price' => 2499,
        'purchase_price' => 1200,
        'stock' => 8,
        'description' => 'A comfortable test shoe.',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('products', [
        'sku' => 'WOMEN-TEST-1',
        'category_id' => $category->id,
        'is_active' => true,
    ]);
    $this->get('/shop?gender=women')->assertSee('Women Test Sneaker');
});

it('requires explicit product category and gender selections and lists mens categories first', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    Category::create([
        'name' => 'Kids Casual Shoes',
        'slug' => 'kids-casual-shoes-test',
        'gender' => 'kids',
    ]);
    Category::create([
        'name' => 'Men Running Shoes',
        'slug' => 'men-running-shoes-test',
        'gender' => 'men',
    ]);

    $response = $this->actingAs($administrator)->get('/admin/products')->assertOk();
    $html = $response->getContent();
    $addProductForm = substr($html, strpos($html, '<details id="add-product"'));
    $menCategoryPosition = strpos($addProductForm, 'Men · Men Running Shoes');
    $kidsCategoryPosition = strpos($addProductForm, 'Kids · Kids Casual Shoes');

    expect($addProductForm)
        ->toContain('<option value="" disabled selected>Select category</option>')
        ->toContain('<option value="" disabled selected>Select gender</option>');
    expect($menCategoryPosition)->toBeLessThan($kidsCategoryPosition);
});

it('creates a mens running shoe with an apostrophe in its name', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    $category = Category::create([
        'name' => 'Men Running Shoes',
        'slug' => 'mens-running-shoes-product-test',
        'gender' => 'men',
    ]);

    $this->actingAs($administrator)
        ->post('/admin/products', [
            'category_id' => $category->id,
            'name' => "Men's Black Running Shoes",
            'sku' => 'MENS-BLACK-RUNNING-001',
            'brand' => 'Nike',
            'gender' => 'men',
            'color' => 'Black',
            'size' => '6,7,8,9,10,11',
            'material' => 'Mesh',
            'sole_type' => 'Rubber',
            'selling_price' => 3200,
            'purchase_price' => 2200,
            'stock' => 12,
        ])
        ->assertRedirect()
        ->assertSessionHas('success', 'Product created.');

    $this->assertDatabaseHas('products', [
        'name' => "Men's Black Running Shoes",
        'sku' => 'MENS-BLACK-RUNNING-001',
        'category_id' => $category->id,
        'gender' => 'men',
    ]);
});

it('preserves submitted product details when category and gender do not match', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    $category = Category::create([
        'name' => 'Kids Sports Shoes',
        'slug' => 'kids-sports-shoes-mismatch-test',
        'gender' => 'kids',
    ]);

    $response = $this->actingAs($administrator)
        ->from('/admin/products')
        ->post('/admin/products', [
            'category_id' => $category->id,
            'name' => "Men's Black Running Shoes",
            'sku' => 'MENS-BLACK-RUNNING-MISMATCH',
            'brand' => 'Nike',
            'gender' => 'men',
            'color' => 'Black',
            'size' => '6,7,8,9,10,11',
            'selling_price' => 3200,
            'purchase_price' => 2200,
            'stock' => 12,
        ]);

    $response->assertRedirect('/admin/products')
        ->assertSessionHasErrors('category_id')
        ->assertSessionHasInput('name', "Men's Black Running Shoes")
        ->assertSessionHasInput('sku', 'MENS-BLACK-RUNNING-MISMATCH');
});

it('stores a product image larger than the previous PHP upload limit', function () {
    Storage::fake('public');

    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    $category = Category::create([
        'name' => 'Men Running Shoes',
        'slug' => 'men-running-shoes-image-test',
        'gender' => 'men',
    ]);

    $this->actingAs($administrator)
        ->post('/admin/products', [
            'category_id' => $category->id,
            'name' => "Men's Black Running Shoes",
            'sku' => 'MENS-BLACK-RUNNING-IMAGE',
            'brand' => 'Nike',
            'gender' => 'men',
            'color' => 'Black',
            'size' => '6,7,8,9,10,11',
            'selling_price' => 3200,
            'purchase_price' => 2200,
            'stock' => 12,
            'image' => UploadedFile::fake()->image('running-shoe.jpg')->size(10000),
        ])
        ->assertRedirect()
        ->assertSessionHas('success', 'Product created.');

    $product = Product::where('sku', 'MENS-BLACK-RUNNING-IMAGE')->firstOrFail();

    Storage::disk('public')->assertExists($product->image);
});
