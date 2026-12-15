<?php

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

function validPostData(array $overrides = []): array
{
    return array_merge([
        'title' => 'How € 25 removed 10 kg of plastic from Scheveningen',
        'blog_category_id' => BlogCategory::factory()->create()->id,
        'excerpt' => '42 volunteers, one Saturday morning.',
        'body' => '<h2>A cleaner coast in one morning</h2><p>Thanks to <strong>you</strong>.</p>',
        'author_name' => 'Blue Current team',
        'status' => 'draft',
        'is_featured' => '0',
    ], $overrides);
}

test('only admins pass the access-admin gate', function () {
    expect(Gate::forUser(User::factory()->admin()->create())->allows('access-admin'))->toBeTrue()
        ->and(Gate::forUser(User::factory()->create())->allows('access-admin'))->toBeFalse();
});

test('guests are sent to the login page', function () {
    $this->get(route('admin.blog.create'))->assertRedirect(route('login'));
});

test('supporters cannot open the admin', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.blog.create'))
        ->assertForbidden();
});

test('supporters cannot create posts', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('admin.blog.store'), validPostData())
        ->assertForbidden();

    expect(BlogPost::count())->toBe(0);
});

test('admins see the new post form', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.blog.create'))
        ->assertOk()
        ->assertSee('New blog post')
        ->assertSee('Added automatically');
});

test('save draft stores a draft with a slug from the title', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.blog.store'), validPostData(['intent' => 'draft']))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.blog.edit', 'how-eur-25-removed-10-kg-of-plastic-from-scheveningen'));

    $post = BlogPost::sole();
    expect($post->status)->toBe('draft')
        ->and($post->user_id)->toBe($admin->id)
        ->and($post->isPublished())->toBeFalse();
});

test('publish without a date publishes right away', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.store'), validPostData(['intent' => 'publish']))
        ->assertSessionHasNoErrors();

    expect(BlogPost::sole()->isPublished())->toBeTrue();
});

test('publish with a future date schedules the post', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.store'), validPostData([
            'intent' => 'publish',
            'published_at' => now()->addWeek()->format('Y-m-d\TH:i'),
        ]));

    $post = BlogPost::sole();
    expect($post->status)->toBe('published')
        ->and($post->isPublished())->toBeFalse();
});

test('choosing "right now" publishes straight away', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.store'), validPostData(['intent' => 'publish', 'publish_when' => 'now', 'published_at' => '']))
        ->assertSessionHasNoErrors();

    expect(BlogPost::sole()->isPublished())->toBeTrue();
});

test('choosing "later" schedules the post for the picked moment', function () {
    $when = now()->addDays(3)->setTime(9, 0);

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.store'), validPostData([
            'intent' => 'publish',
            'publish_when' => 'later',
            'published_at' => $when->format('Y-m-d\TH:i'),
        ]))
        ->assertSessionHasNoErrors();

    $post = BlogPost::sole();
    expect($post->isPublished())->toBeFalse()
        ->and($post->published_at->equalTo($when))->toBeTrue();
});

test('choosing "later" needs a day and time in the future', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.blog.store'), validPostData(['intent' => 'publish', 'publish_when' => 'later', 'published_at' => '']))
        ->assertSessionHasErrors('published_at');

    $this->actingAs($admin)
        ->post(route('admin.blog.store'), validPostData([
            'intent' => 'publish',
            'publish_when' => 'later',
            'published_at' => now()->subDay()->format('Y-m-d\TH:i'),
        ]))
        ->assertSessionHasErrors('published_at');

    expect(BlogPost::count())->toBe(0);
});

test('updating a live post keeps its original publish date', function () {
    $post = BlogPost::factory()->create(['status' => 'published', 'published_at' => now()->subWeek()->startOfMinute()]);
    $original = $post->published_at;

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.blog.update', $post), validPostData([
            'slug' => $post->slug,
            'intent' => 'publish',
            'publish_when' => 'now',
            'published_at' => '',
        ]))
        ->assertSessionHasNoErrors();

    expect($post->refresh()->published_at->equalTo($original))->toBeTrue();
});

test('the publish panel explains where a post stands', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin.blog.create'))
        ->assertSee('When should visitors see this post?')
        ->assertSee('Not on the blog yet.');

    $live = BlogPost::factory()->create(['status' => 'published', 'published_at' => now()->subDay()]);
    $this->actingAs($admin)->get(route('admin.blog.edit', $live))
        ->assertSee('Live on the blog')
        ->assertSee('Move to drafts');

    $scheduled = BlogPost::factory()->create(['status' => 'published', 'published_at' => now()->addDay()]);
    $this->actingAs($admin)->get(route('admin.blog.edit', $scheduled))
        ->assertSee('Scheduled.')
        ->assertSee('Schedule post');
});

test('a duplicate title gets a unique slug', function () {
    BlogPost::factory()->create(['slug' => 'beach-day']);

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.store'), validPostData(['title' => 'Beach day', 'slug' => '']))
        ->assertSessionHasErrors(['slug' => 'Another post already uses this link. Change the title or edit the link.']);
});

test('the post body is sanitized before it is saved', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.store'), validPostData([
            'body' => '<p onclick="steal()">Hi <script>alert(1)</script><a href="javascript:alert(1)">link</a></p><img src="/storage/blog/a.png" onerror="alert(1)">',
        ]));

    expect(BlogPost::sole()->body)->toBe('<p>Hi <a>link</a></p><img src="/storage/blog/a.png">');
});

test('required fields are validated', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.store'), [])
        ->assertSessionHasErrors(['title', 'blog_category_id', 'body' => 'Write some content before saving.', 'author_name', 'status']);
});

test('the excerpt is limited to 160 characters', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.store'), validPostData(['excerpt' => str_repeat('a', 161)]))
        ->assertSessionHasErrors('excerpt');
});

test('admins can update a post and replace the hero image', function () {
    Storage::fake('public');
    $post = BlogPost::factory()->create(['hero_image' => 'blog/heroes/old.jpg']);
    Storage::disk('public')->put('blog/heroes/old.jpg', 'old');

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.blog.update', $post), validPostData([
            'title' => 'New title',
            'slug' => $post->slug,
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 1600, 600),
            'is_featured' => '1',
        ]))
        ->assertSessionHasNoErrors();

    $post->refresh();
    expect($post->title)->toBe('New title')
        ->and($post->is_featured)->toBeTrue();
    Storage::disk('public')->assertMissing('blog/heroes/old.jpg');
    Storage::disk('public')->assertExists($post->hero_image);
});

test('admins can delete a post', function () {
    $post = BlogPost::factory()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->delete(route('admin.blog.destroy', $post))
        ->assertRedirect(route('admin.blog.index'));

    $this->assertModelMissing($post);
});

test('admins can upload an image for the content', function () {
    Storage::fake('public');

    $response = $this->actingAs(User::factory()->admin()->create())
        ->postJson(route('admin.blog.images.store'), ['image' => UploadedFile::fake()->image('photo.png')])
        ->assertOk();

    expect($response->json('url'))->toContain('/storage/blog/content/');
});

test('hero images up to 10 MB are accepted and big photos are scaled down', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.store'), validPostData([
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 4000, 1500)->size(8000),
        ]))
        ->assertSessionHasNoErrors();

    $path = BlogPost::sole()->hero_image;
    Storage::disk('public')->assertExists($path);
    expect(getimagesize(Storage::disk('public')->path($path))[0])->toBe(2400);
});

test('hero images over 10 MB are refused with a clear message', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.store'), validPostData([
            'hero_image' => UploadedFile::fake()->image('hero.jpg')->size(11000),
        ]))
        ->assertSessionHasErrors(['hero_image' => 'The hero image can be at most 10 MB.']);
});
