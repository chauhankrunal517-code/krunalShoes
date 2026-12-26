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

it('renders the admin dashboard for administrator accounts', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);

    $this->actingAs($administrator)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Admin central')
        ->assertSee('Store overview')
        ->assertSee('Logout')
        ->assertSee(route('logout'));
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

    $response->assertRedirect()
        ->assertSessionHas('success', 'Product added successfully!');
    $this->assertDatabaseHas('products', [
        'sku' => 'WOMEN-TEST-1',
        'category_id' => $category->id,
        'is_active' => true,
    ]);
    $this->get('/admin/products')
        ->assertOk()
        ->assertSee('Product added successfully!');
    $this->get('/shop')->assertOk()->assertSee('Women Test Sneaker');
    $this->get('/shop?gender=women')->assertOk()->assertSee('Women Test Sneaker');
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
        ->assertSessionHas('success', 'Product added successfully!');

    $this->assertDatabaseHas('products', [
        'name' => "Men's Black Running Shoes",
        'sku' => 'MENS-BLACK-RUNNING-001',
        'category_id' => $category->id,
        'gender' => 'men',
    ]);

    $this->get('/shop?gender=men')
        ->assertOk()
        ->assertSee("Men's Black Running Shoes");
});

it('shows newly added kids products in the kids shop collection', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    $category = Category::create([
        'name' => 'Kids Sports Shoes',
        'slug' => 'kids-sports-shoes-shop-test',
        'gender' => 'kids',
    ]);

    $this->actingAs($administrator)
        ->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Kids Shop Test Sneaker',
            'sku' => 'KIDS-SHOP-TEST-1',
            'brand' => 'Krunal',
            'gender' => 'kids',
            'color' => 'Red',
            'size' => '1,2,3,4,5',
            'selling_price' => 1499,
            'stock' => 6,
        ])
        ->assertRedirect()
        ->assertSessionHas('success', 'Product added successfully!');

    $this->get('/shop?gender=kids')
        ->assertOk()
        ->assertSee('Kids Shop Test Sneaker');
});

it('shows validation errors when an admin product cannot be saved', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    $category = Category::create([
        'name' => 'Men Casual Shoes',
        'slug' => 'men-casual-shoes-validation-test',
        'gender' => 'men',
    ]);

    $response = $this->actingAs($administrator)
        ->from('/admin/products')
        ->followingRedirects()
        ->post('/admin/products', [
            'category_id' => $category->id,
            'gender' => 'men',
            'color' => 'Black',
            'size' => '6,7,8',
            'selling_price' => 1800,
            'stock' => 5,
        ]);

    $response->assertOk()
        ->assertSee('There was a problem saving your changes.')
        ->assertSee('The name field is required.')
        ->assertSee('The sku field is required.')
        ->assertSee('The brand field is required.');
});

it('explains when PHP cannot create its upload temporary directory', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    $category = Category::create([
        'name' => 'Men Casual Shoes',
        'slug' => 'men-casual-shoes-upload-temp-test',
        'gender' => 'men',
    ]);
    $invalidUpload = new UploadedFile('', 'shoe.jpg', 'image/jpeg', UPLOAD_ERR_NO_TMP_DIR, true);

    $response = $this->actingAs($administrator)
        ->from('/admin/products')
        ->followingRedirects()
        ->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Upload Error Test Shoe',
            'sku' => 'UPLOAD-ERROR-001',
            'brand' => 'Krunal',
            'gender' => 'men',
            'color' => 'Black',
            'size' => '6,7,8',
            'selling_price' => 1800,
            'stock' => 5,
            'image' => $invalidUpload,
        ]);

    $response->assertOk()
        ->assertSee('PHP could not find its upload temporary directory.');
});

it('allows administrators to edit products and shows the changes in the shop', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    $category = Category::create([
        'name' => 'Men Casual Shoes',
        'slug' => 'men-casual-shoes-edit-test',
        'gender' => 'men',
    ]);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Original Admin Sneaker',
        'slug' => 'original-admin-sneaker',
        'sku' => 'ADMIN-EDIT-001',
        'brand' => 'Krunal',
        'gender' => 'men',
        'selling_price' => 1800,
        'stock' => 5,
        'is_active' => true,
    ]);

    $this->actingAs($administrator)
        ->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'name' => 'Edited Admin Sneaker',
            'sku' => 'ADMIN-EDIT-001',
            'brand' => 'Krunal',
            'gender' => 'men',
            'selling_price' => 2200,
            'stock' => 8,
            'is_active' => true,
        ])
        ->assertRedirect()
        ->assertSessionHas('success', 'Product updated successfully!');

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Edited Admin Sneaker',
        'selling_price' => 2200,
        'stock' => 8,
    ]);

    $this->get('/shop?gender=men')
        ->assertOk()
        ->assertSee('Edited Admin Sneaker')
        ->assertDontSee('Original Admin Sneaker');
});

it('allows administrators to delete products and removes them from the shop', function () {
    Storage::fake('public');

    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    $category = Category::create([
        'name' => 'Women Flats',
        'slug' => 'women-flats-delete-test',
        'gender' => 'women',
    ]);
    $imagePath = 'products/admin-delete-test.jpg';
    Storage::disk('public')->put($imagePath, 'test image');
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Admin Delete Test Flat',
        'slug' => 'admin-delete-test-flat',
        'sku' => 'ADMIN-DELETE-001',
        'brand' => 'Krunal',
        'gender' => 'women',
        'selling_price' => 1200,
        'stock' => 4,
        'image' => $imagePath,
        'is_active' => true,
    ]);

    $this->actingAs($administrator)
        ->get('/admin/products')
        ->assertOk()
        ->assertSee('Delete Admin Delete Test Flat');

    $this->delete(route('admin.products.destroy', $product))
        ->assertRedirect()
        ->assertSessionHas('success', 'Product deleted successfully!');

    $this->assertDatabaseMissing('products', ['id' => $product->id]);
    Storage::disk('public')->assertMissing($imagePath);
    $this->get('/shop?gender=women')
        ->assertOk()
        ->assertDontSee('Admin Delete Test Flat');
});

it('forbids customers from deleting products', function () {
    $customer = User::factory()->create(['role' => 'customer']);
    $category = Category::create([
        'name' => 'Men Trail Shoes',
        'slug' => 'men-trail-shoes-delete-permission-test',
        'gender' => 'men',
    ]);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Protected Product',
        'slug' => 'protected-product',
        'sku' => 'PROTECTED-DELETE-001',
        'brand' => 'Krunal',
        'gender' => 'men',
        'selling_price' => 2000,
        'stock' => 3,
        'is_active' => true,
    ]);

    $this->actingAs($customer)
        ->delete(route('admin.products.destroy', $product))
        ->assertForbidden();

    $this->assertDatabaseHas('products', ['id' => $product->id]);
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

it('stores a product image larger than the admin upload limit', function () {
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
            'image' => UploadedFile::fake()->image('running-shoe.jpg')->size(20000),
        ])
        ->assertRedirect()
        ->assertSessionHas('success', 'Product added successfully!');

    $product = Product::where('sku', 'MENS-BLACK-RUNNING-IMAGE')->firstOrFail();

    Storage::disk('public')->assertExists($product->image);
});
