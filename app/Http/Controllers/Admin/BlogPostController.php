<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BlogController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogPostRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Role;
use App\Models\User;
use App\Services\BlogContentSanitizer;
use App\Services\BlogImageStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function __construct(
        private BlogContentSanitizer $sanitizer,
        private BlogImageStore $images,
    ) {}

    public function index(): View
    {
        $posts = BlogPost::with('category')->latest('updated_at')->paginate(15);

        return view('admin.blog.index', ['posts' => $posts]);
    }

    public function create(): View
    {
        $post = new BlogPost([
            'status' => BlogPost::STATUS_DRAFT,
            'author_name' => 'Blue Current team',
            'illustration' => 'beach',
        ]);

        return view('admin.blog.form', $this->formData($post));
    }

    public function store(BlogPostRequest $request): RedirectResponse
    {
        $post = new BlogPost;
        $post->user_id = $request->user()->id;
        $this->fillPost($post, $request);
        $post->save();

        return redirect()
            ->route('admin.blog.edit', $post)
            ->with('status', $post->status === BlogPost::STATUS_PUBLISHED ? 'Post published.' : 'Draft saved.');
    }

    public function edit(BlogPost $post): View
    {
        return view('admin.blog.form', $this->formData($post));
    }

    public function update(BlogPostRequest $request, BlogPost $post): RedirectResponse
    {
        $this->fillPost($post, $request);
        $post->save();

        return redirect()
            ->route('admin.blog.edit', $post)
            ->with('status', $post->status === BlogPost::STATUS_PUBLISHED ? 'Post published.' : 'Draft saved.');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        if ($post->hero_image) {
            Storage::disk('public')->delete($post->hero_image);
        }

        $post->delete();

        return redirect()->route('admin.blog.index')->with('status', 'Post deleted.');
    }

    // Shows the post the way visitors will see it, also when it is still a draft.
    public function preview(BlogPost $post): View
    {
        return view('blog.show', [
            'post' => $post->load('category'),
            'related' => BlogController::relatedPosts($post),
            'isPreview' => true,
        ]);
    }

    // Image button in the editor: uploads a picture and returns its URL.
    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.BlogImageStore::MAX_KILOBYTES],
        ]);

        $path = $this->images->store($request->file('image'), 'blog/content', 1600);

        // Root-relative (/storage/...) so the image works on any host, whatever APP_URL says.
        return response()->json(['url' => '/storage/'.$path]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(BlogPost $post): array
    {
        $adminNames = User::where('role_id', Role::ADMIN)->orderBy('name')->pluck('name');

        return [
            'post' => $post,
            'categories' => BlogCategory::orderBy('name')->get(),
            'authors' => collect(['Blue Current team'])->merge($adminNames)->push($post->author_name)->filter()->unique()->values(),
        ];
    }

    private function fillPost(BlogPost $post, BlogPostRequest $request): void
    {
        $data = $request->validated();

        $status = match ($data['intent'] ?? null) {
            'publish' => BlogPost::STATUS_PUBLISHED,
            'draft' => BlogPost::STATUS_DRAFT,
            default => $data['status'],
        };

        $publishedAt = match ($data['publish_when'] ?? null) {
            // A post that is already live keeps its original date; otherwise it goes live now.
            'now' => $post->isPublished() ? $post->published_at : null,
            default => $data['published_at'] ?? null,
        };
        if ($status === BlogPost::STATUS_PUBLISHED && $publishedAt === null) {
            $publishedAt = now();
        }

        $post->fill([
            'title' => $data['title'],
            'slug' => BlogPost::makeSlug($data['slug'], $post->id),
            'blog_category_id' => $data['blog_category_id'],
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $this->sanitizer->clean($data['body']),
            'author_name' => $data['author_name'],
            'status' => $status,
            'published_at' => $publishedAt,
            'is_featured' => $data['is_featured'],
            'illustration' => $data['illustration'] ?? $post->illustration ?? 'beach',
        ]);

        if ($request->boolean('remove_hero_image') && $post->hero_image) {
            Storage::disk('public')->delete($post->hero_image);
            $post->hero_image = null;
        }

        if ($request->hasFile('hero_image')) {
            if ($post->hero_image) {
                Storage::disk('public')->delete($post->hero_image);
            }

            $post->hero_image = $this->images->store($request->file('hero_image'), 'blog/heroes', 2400);
        }
    }
}
