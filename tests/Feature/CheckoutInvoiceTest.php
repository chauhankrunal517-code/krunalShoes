<?php

use App\Mail\OrderInvoiceMail;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

it('sends the invoice after checkout and leaves non-simulated payments pending', function () {
    Mail::fake();

    $customer = User::factory()->create();
    $category = Category::create([
        'name' => 'Men Running Shoes',
        'slug' => 'checkout-running-shoes',
        'gender' => 'men',
    ]);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Checkout Runner',
        'slug' => 'checkout-runner',
        'sku' => 'CHECKOUT-001',
        'selling_price' => 1500,
        'stock' => 5,
    ]);
    CartItem::create([
        'user_id' => $customer->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'size' => '8',
        'color' => 'Black',
    ]);

    $response = $this->actingAs($customer)->post('/checkout', [
        'customer_name' => $customer->name,
        'email' => $customer->email,
        'phone' => '9876543210',
        'house' => '10',
        'street' => 'Market Road',
        'city' => 'Rajkot',
        'state' => 'Gujarat',
        'pin_code' => '360001',
        'country' => 'India',
        'payment_method' => 'card',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('orders', [
        'email' => $customer->email,
        'payment_method' => 'card',
        'payment_status' => 'pending',
    ]);
    $order = Order::where('email', $customer->email)->firstOrFail();
    expect([
        'subtotal' => (float) $order->subtotal,
        'gst' => (float) $order->gst,
        'delivery_charge' => (float) $order->delivery_charge,
        'grand_total' => (float) $order->grand_total,
    ])->toBe([
        'subtotal' => 3000.0,
        'gst' => 540.0,
        'delivery_charge' => 0.0,
        'grand_total' => 3540.0,
    ]);
    $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
    $this->assertDatabaseMissing('cart_items', ['user_id' => $customer->id]);
    Mail::assertSent(OrderInvoiceMail::class);
});
