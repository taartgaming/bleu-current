<?php

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use App\Services\BlogContentSanitizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('the blog overview lists published posts only', function () {
    $published = BlogPost::factory()->create(['title' => 'Published story']);
    BlogPost::factory()->draft()->create(['title' => 'Draft story']);
    BlogPost::factory()->scheduled()->create(['title' => 'Scheduled story']);

    $this->get(route('blog.index'))
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee('Draft story')
        ->assertDontSee('Scheduled story');
});

test('a category page only shows posts from that category', function () {
    $category = BlogCategory::factory()->create(['name' => 'Impact report']);
    BlogPost::factory()->for($category, 'category')->create(['title' => 'Cleanup in Scheveningen']);
    BlogPost::factory()->create(['title' => 'Post in another category']);

    $this->get(route('blog.category', $category))
        ->assertOk()
        ->assertSee('Impact report')
        ->assertSee('Cleanup in Scheveningen')
        ->assertDontSee('Post in another category');
});

test('posts can be sorted oldest first', function () {
    BlogPost::factory()->create(['title' => 'Older post', 'published_at' => now()->subDays(10)]);
    BlogPost::factory()->create(['title' => 'Newer post', 'published_at' => now()->subDay()]);

    $this->get(route('blog.index'))->assertSeeInOrder(['Newer post', 'Older post']);
    $this->get(route('blog.index', ['sort' => 'oldest']))->assertSeeInOrder(['Older post', 'Newer post']);
});

test('a published post can be read', function () {
    $post = BlogPost::factory()->create([
        'title' => 'How € 25 removed 10 kg of plastic',
        'body' => '<h2>A cleaner coast</h2><p>Forty-two volunteers.</p>',
    ]);
    $related = BlogPost::factory()->for($post->category, 'category')->create(['title' => 'Related story']);

    $this->get(route('blog.show', $post))
        ->assertOk()
        ->assertSee('How € 25 removed 10 kg of plastic')
        ->assertSee('<h2>A cleaner coast</h2>', false)
        ->assertSee('Every euro counts')
        ->assertSee('Keep reading')
        ->assertSee($related->title);
});

test('draft and scheduled posts are not visible to visitors', function (string $state) {
    $post = BlogPost::factory()->{$state}()->create();

    $this->get(route('blog.show', $post))->assertNotFound();
})->with(['draft', 'scheduled']);

test('post titles are escaped', function () {
    $post = BlogPost::factory()->create(['title' => '<script>alert("x")</script>']);

    $this->get(route('blog.show', $post))
        ->assertOk()
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee('<script>alert("x")</script>', false);
});

test('admins can preview a draft post', function () {
    $post = BlogPost::factory()->draft()->create(['title' => 'Unfinished story']);

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.blog.preview', $post))
        ->assertOk()
        ->assertSee('Unfinished story')
        ->assertSee('visitors cannot see this post yet');
});

test('a post has share buttons for WhatsApp, Facebook, X, email and Bluesky', function () {
    $post = BlogPost::factory()->create(['title' => 'Clean beaches']);
    $url = rawurlencode(route('blog.show', $post));

    $this->get(route('blog.show', $post))
        ->assertOk()
        ->assertSee('https://wa.me/?text=Clean%20beaches%20'.$url, false)
        ->assertSee('https://www.facebook.com/sharer/sharer.php?u='.$url, false)
        ->assertSee('https://x.com/intent/post?text=Clean%20beaches&amp;url='.$url, false)
        ->assertSee('mailto:?subject=Clean%20beaches', false)
        ->assertSee('https://bsky.app/intent/compose?text=Clean%20beaches%20'.$url, false);
});

test('an image uploaded in the editor gets a URL that works on any host', function () {
    Storage::fake('public');

    $response = $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.blog.images.store'), [
            'image' => UploadedFile::fake()->image('photo.jpg', 800, 450),
        ], ['Accept' => 'application/json'])
        ->assertOk();

    $url = $response->json('url');

    expect($url)->toStartWith('/storage/blog/content/');
    Storage::disk('public')->assertExists(substr($url, strlen('/storage/')));
});

test('image URLs saved with the full APP_URL are made relative again', function () {
    $prefix = rtrim(config('filesystems.disks.public.url'), '/');

    $html = app(BlogContentSanitizer::class)
        ->clean('<figure><img src="'.$prefix.'/blog/content/a.png" alt=""></figure>');

    expect($html)->toBe('<figure><img src="/storage/blog/content/a.png" alt=""></figure>');
});
