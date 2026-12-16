<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('supporters cannot open or change the users page', function () {
    $supporter = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($supporter)->get(route('admin.users.index'))->assertForbidden();
    $this->actingAs($supporter)
        ->put(route('admin.users.update', $other), ['name' => 'X', 'email' => 'x@example.com', 'role_id' => Role::ADMIN])
        ->assertForbidden();
    $this->actingAs($supporter)->delete(route('admin.users.destroy', $other))->assertForbidden();

    expect($other->fresh()->name)->not->toBe('X');
});

test('admins see the users list and can search it', function () {
    User::factory()->create(['name' => 'Elliot Anderson', 'email' => 'elliot@example.com']);
    User::factory()->create(['name' => 'Darlene Alderson']);

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.users.index', ['search' => 'elliot']))
        ->assertOk()
        ->assertSee('Elliot Anderson')
        ->assertDontSee('Darlene Alderson');
});

test('admins can open the edit panel of a user', function () {
    $user = User::factory()->create(['name' => 'Elliot Anderson']);

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.users.edit', $user))
        ->assertOk()
        ->assertSee('Edit user')
        ->assertSee('elliot-anderson');
});

test('admins can change name, email and role of a user', function () {
    $user = User::factory()->create(['name' => 'Elliot Anderson']);

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.users.update', $user), [
            'name' => 'Mr Robot',
            'email' => 'robot@example.com',
            'role_id' => Role::ADMIN,
            'email_verified' => 1,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $user->refresh();
    expect($user->name)->toBe('Mr Robot')
        ->and($user->email)->toBe('robot@example.com')
        ->and($user->slug)->toBe('mr-robot')
        ->and($user->isAdmin())->toBeTrue();
});

test('admins can upload and remove a profile picture', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $fields = ['name' => $user->name, 'email' => $user->email, 'role_id' => Role::SUPPORTER];

    $this->actingAs($admin)
        ->put(route('admin.users.update', $user), [...$fields, 'avatar' => UploadedFile::fake()->image('me.jpg', 200, 200)])
        ->assertSessionHasNoErrors();

    $path = $user->fresh()->avatar;
    expect($path)->not->toBeNull();
    Storage::disk('public')->assertExists($path);

    $this->actingAs($admin)
        ->put(route('admin.users.update', $user), [...$fields, 'remove_avatar' => 1])
        ->assertSessionHasNoErrors();

    expect($user->fresh()->avatar)->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

test('an admin cannot take away their own admin role', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('admin.users.update', $admin), ['name' => $admin->name, 'email' => $admin->email, 'role_id' => Role::SUPPORTER])
        ->assertSessionHasErrors('role_id');

    expect($admin->fresh()->isAdmin())->toBeTrue();
});

test('admins can delete another user but not themselves', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->actingAs($admin)->delete(route('admin.users.destroy', $user))->assertRedirect(route('admin.users.index'));
    expect(User::find($user->id))->toBeNull();

    $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertSessionHasErrors('user');
    expect(User::find($admin->id))->not->toBeNull();
});
