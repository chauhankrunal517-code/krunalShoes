<?php

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

it('shows the customer account dashboard with personal data and recent activity', function () {
    $customer = User::factory()->create([
        'name' => 'Arjun Patel',
        'email' => 'arjun@example.com',
        'phone' => '9876543210',
    ]);

    $category = Category::create([
        'name' => 'Men Running Shoes',
        'slug' => 'profile-men-running-shoes',
        'gender' => 'men',
    ]);

    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Profile Trail Runner',
        'slug' => 'profile-trail-runner',
        'sku' => 'PROFILE-TRAIL-001',
        'brand' => 'Krunal',
        'selling_price' => 2500,
        'stock' => 8,
    ]);

    Order::create([
        'order_number' => 'ORD-PROFILE-001',
        'user_id' => $customer->id,
        'customer_name' => $customer->name,
        'email' => $customer->email,
        'phone' => $customer->phone,
        'shipping_address' => '12 Market Road, Pune',
        'subtotal' => 2500,
        'grand_total' => 2500,
        'payment_status' => 'paid',
        'status' => 'delivered',
    ]);

    Address::create([
        'user_id' => $customer->id,
        'label' => 'Home',
        'full_name' => $customer->name,
        'phone' => $customer->phone,
        'house' => '12',
        'street' => 'Market Road',
        'city' => 'Pune',
        'state' => 'Maharashtra',
        'pin_code' => '411001',
        'country' => 'India',
        'is_default_shipping' => true,
    ]);

    $otherCustomer = User::factory()->create();
    Order::create([
        'order_number' => 'ORD-PRIVATE-001',
        'user_id' => $otherCustomer->id,
        'customer_name' => $otherCustomer->name,
        'email' => $otherCustomer->email,
        'phone' => '1234567890',
        'shipping_address' => 'Private address',
        'subtotal' => 9999,
        'grand_total' => 9999,
    ]);

    $response = $this->actingAs($customer)->get(route('account.profile'));

    $response->assertOk()
        ->assertSee('Welcome back, Arjun Patel')
        ->assertSee('ORD-PROFILE-001')
        ->assertSee('12, Market Road')
        ->assertSee('arjun@example.com')
        ->assertSee('Profile Trail Runner')
        ->assertSee('Add to wishlist')
        ->assertSee(route('account.wishlist.toggle', $product))
        ->assertDontSee('0.00% OFF')
        ->assertSee(route('account.profile.update'))
        ->assertSee(route('account.password.update'))
        ->assertDontSee('ORD-PRIVATE-001');
});

it('requires authentication to view the customer profile dashboard', function () {
    $this->get(route('account.profile'))
        ->assertRedirect(route('login'));
});

it('shows useful empty states before the customer has orders or an address', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->get(route('account.profile'))
        ->assertOk()
        ->assertSee('You have no orders yet.')
        ->assertSee('You haven’t saved a shipping address yet.')
        ->assertSee('New recommendations will appear here as products are added to the shop.');
});
