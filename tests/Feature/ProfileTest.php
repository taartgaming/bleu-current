<?php

use App\Models\User;
use Database\Seeders\RoleSeeder;

beforeEach(function () {
    // users.role_id defaults to 3 and has a foreign key to roles
    $this->seed(RoleSeeder::class);
});

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});

test('slug is updated when the name changes', function () {
    $user = User::factory()->create(['name' => 'Old Name']);
    $this->assertSame('old-name', $user->slug);

    $this->actingAs($user)
        ->patch('/profile', [
            'name' => 'New Name',
            'email' => $user->email,
        ])
        ->assertSessionHasNoErrors();

    $this->assertSame('new-name', $user->refresh()->slug);
    $this->get('/users/new-name')->assertOk();
    $this->get('/users/old-name')->assertNotFound();
});

test('updated slug stays unique', function () {
    User::factory()->create(['name' => 'Taken Name']);
    $user = User::factory()->create(['name' => 'Other Name']);

    $user->update(['name' => 'Taken Name']);

    $this->assertSame('taken-name-2', $user->refresh()->slug);
});

test('slug is unchanged when the name is unchanged', function () {
    User::factory()->create(['name' => 'Same Name']);
    $user = User::factory()->create(['name' => 'Same Name']);
    $this->assertSame('same-name-2', $user->slug);

    $user->update(['email' => 'changed@example.com']);

    $this->assertSame('same-name-2', $user->refresh()->slug);
});
