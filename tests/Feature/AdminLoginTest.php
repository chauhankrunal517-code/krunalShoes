<?php

use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('logs an administrator into the admin panel with valid credentials', function () {
    $administrator = User::factory()->create([
        'email' => 'admin-login@example.test',
        'password' => Hash::make('Correct-Horse-123'),
        'role' => 'admin',
    ]);
    Admin::create(['user_id' => $administrator->id]);

    $response = $this->post('/login', [
        'email' => 'admin-login@example.test',
        'password' => 'Correct-Horse-123',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($administrator);
});

it('redirects customers to the home page after a successful login', function () {
    $customer = User::factory()->create([
        'email' => 'customer-login@example.test',
        'password' => Hash::make('Correct-Horse-123'),
        'role' => 'customer',
    ]);

    $response = $this->post('/login', [
        'email' => 'customer-login@example.test',
        'password' => 'Correct-Horse-123',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticatedAs($customer);
});

it('logs administrators out to the login page', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);

    $this->actingAs($administrator)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

it('keeps customer logout redirected to the home page', function () {
    $customer = User::factory()->create(['role' => 'customer']);

    $this->actingAs($customer)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});
