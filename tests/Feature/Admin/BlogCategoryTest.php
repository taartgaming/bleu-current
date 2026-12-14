<?php

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('supporters cannot open or create categories', function () {
    $supporter = User::factory()->create();

    $this->actingAs($supporter)->get(route('admin.categories.index'))->assertForbidden();
    $this->actingAs($supporter)
        ->post(route('admin.categories.store'), ['name' => 'News', 'illustration' => 'beach'])
        ->assertForbidden();

    expect(BlogCategory::count())->toBe(0);
});

test('admins see the categories page with post counts', function () {
    $category = BlogCategory::factory()->create(['name' => 'Impact report']);
    BlogPost::factory()->count(2)->for($category, 'category')->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.categories.index'))
        ->assertOk()
        ->assertSee('Impact report')
        ->assertSee('New category');
});

test('admins can create a category with a slug from the name', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.categories.store'), [
            'name' => 'Beach clean-ups',
            'description' => 'Stories from the coast.',
            'illustration' => 'boat',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.categories.index'));

    $category = BlogCategory::sole();
    expect($category->slug)->toBe('beach-clean-ups')
        ->and($category->illustration)->toBe('boat');

    $this->get(route('blog.category', $category))->assertOk();
});

test('category names and links must be unique', function () {
    BlogCategory::factory()->create(['name' => 'News', 'slug' => 'news']);

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.categories.store'), ['name' => 'News', 'illustration' => 'beach'])
        ->assertSessionHasErrors(['name', 'slug']);

    expect(BlogCategory::count())->toBe(1);
});

test('admins can rename a category', function () {
    $category = BlogCategory::factory()->create(['name' => 'News', 'slug' => 'news']);

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.categories.update', $category), [
            'name' => 'Updates',
            'slug' => 'news',
            'illustration' => 'sunset',
        ])
        ->assertSessionHasNoErrors();

    expect($category->fresh())
        ->name->toBe('Updates')
        ->slug->toBe('news')
        ->illustration->toBe('sunset');
});

test('empty categories can be deleted, categories with posts cannot', function () {
    $admin = User::factory()->admin()->create();
    $empty = BlogCategory::factory()->create();
    $used = BlogCategory::factory()->create();
    BlogPost::factory()->for($used, 'category')->create();

    $this->actingAs($admin)->delete(route('admin.categories.destroy', $empty))->assertSessionHasNoErrors();
    $this->actingAs($admin)->delete(route('admin.categories.destroy', $used))->assertSessionHasErrors('category');

    expect(BlogCategory::pluck('id')->all())->toBe([$used->id]);
});

test('admins can upload, replace and remove a category thumbnail', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();
    $data = ['name' => 'News', 'illustration' => 'beach'];

    $this->actingAs($admin)
        ->post(route('admin.categories.store'), $data + ['thumbnail' => UploadedFile::fake()->image('news.jpg', 352, 232)])
        ->assertSessionHasNoErrors();

    $category = BlogCategory::sole();
    $first = $category->thumbnail;
    Storage::disk('public')->assertExists($first);
    expect($category->thumbnailUrl())->toContain('storage/blog/categories/');

    $this->actingAs($admin)
        ->put(route('admin.categories.update', $category), $data + ['thumbnail' => UploadedFile::fake()->image('new.png')])
        ->assertSessionHasNoErrors();

    $second = $category->fresh()->thumbnail;
    Storage::disk('public')->assertMissing($first);
    Storage::disk('public')->assertExists($second);

    $this->actingAs($admin)
        ->put(route('admin.categories.update', $category), $data + ['remove_thumbnail' => '1'])
        ->assertSessionHasNoErrors();

    Storage::disk('public')->assertMissing($second);
    expect($category->fresh()->thumbnail)->toBeNull()
        ->and($category->fresh()->thumbnailUrl())->toContain('images/blog/thumb-beach.svg');
});

test('the category thumbnail must be an image', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.categories.store'), [
            'name' => 'News',
            'illustration' => 'beach',
            'thumbnail' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
        ])
        ->assertSessionHasErrors('thumbnail');

    expect(BlogCategory::count())->toBe(0);
});
