<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config(['services.turnstile.secret_key' => 'test-secret']);
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);
});

test('the seeded admin can log in with username admin and password admin', function () {
    $this->seed(AdminUserSeeder::class);

    $this->post('/login', [
        'email' => 'admin',
        'password' => 'admin',
        'cf-turnstile-response' => 'token',
    ]);

    $this->assertAuthenticated();
    expect(auth()->user()->isAdmin())->toBeTrue();
});

test('a wrong password for a username is refused', function () {
    $this->seed(AdminUserSeeder::class);

    $this->post('/login', [
        'email' => 'admin',
        'password' => 'wrong',
        'cf-turnstile-response' => 'token',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('new users get the supporter role', function () {
    $user = User::factory()->create();

    expect($user->fresh()->role->name)->toBe('supporter');
});
