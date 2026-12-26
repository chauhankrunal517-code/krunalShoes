<?php

use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Config;

it('shows current store, checkout and security settings with browser theme controls', function () {
    $administrator = User::factory()->create(['role' => 'admin']);
    Admin::create(['user_id' => $administrator->id]);
    Config::set('app.name', 'Krunal Shoes');
    Config::set('app.url', 'https://krunalshoes.example.test');
    Config::set('mail.from.address', 'support@krunalshoes.example.test');

    $this->actingAs($administrator)
        ->get(route('admin.settings'))
        ->assertOk()
        ->assertSee('Krunal Shoes')
        ->assertSee('https://krunalshoes.example.test')
        ->assertSee('support@krunalshoes.example.test')
        ->assertSee('INR')
        ->assertSee('18%')
        ->assertSee('₹79')
        ->assertSee('₹999')
        ->assertSee('8 characters')
        ->assertSee('6 requests per minute')
        ->assertSee('data-admin-shell', false)
        ->assertSee('data-admin-theme-option="light"', false)
        ->assertSee('data-admin-theme-option="dark"', false)
        ->assertDontSee('MAIL_PASSWORD');
});
