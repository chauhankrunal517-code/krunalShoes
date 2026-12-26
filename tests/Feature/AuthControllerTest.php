<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

it('shows password recovery links from the login page', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee(route('password.request'));

    $this->get(route('password.request'))
        ->assertOk()
        ->assertSee(route('password.email'));

    $this->get(route('password.reset', [
        'token' => 'sample-token',
        'email' => 'customer@example.test',
    ]))
        ->assertOk()
        ->assertSee('customer@example.test')
        ->assertSee('name="token"', false);
});

it('emails a reset notification without revealing whether the address exists', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('status', 'If an account exists, a password reset link will be sent to that email address.');

    Notification::assertSentTo($user, ResetPassword::class);
});

it('shows the same reset-link response for an unknown email without sending a notification', function () {
    Notification::fake();

    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => 'unknown@example.test'])
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('status', 'If an account exists, a password reset link will be sent to that email address.');

    Notification::assertNothingSent();
});

it('updates the password and returns the user to login with a valid token', function () {
    $user = User::factory()->create(['password' => 'OldPassword-123']);
    $token = Password::createToken($user);

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'NewPassword-123',
        'password_confirmation' => 'NewPassword-123',
    ])
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', 'Your password has been reset. Please log in.');

    expect(Hash::check('NewPassword-123', $user->fresh()->password))->toBeTrue();
    $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
});

it('rejects an invalid reset token without changing the password', function () {
    $user = User::factory()->create(['password' => 'OldPassword-123']);

    $this->from(route('password.reset', [
        'token' => 'invalid-token',
        'email' => $user->email,
    ]))
        ->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'NewPassword-123',
            'password_confirmation' => 'NewPassword-123',
        ])
        ->assertRedirect(route('password.reset', [
            'token' => 'invalid-token',
            'email' => $user->email,
        ]))
        ->assertSessionHasErrors('email');

    expect(Hash::check('OldPassword-123', $user->fresh()->password))->toBeTrue();
});
