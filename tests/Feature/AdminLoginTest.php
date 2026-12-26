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
