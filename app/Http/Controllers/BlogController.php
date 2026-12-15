<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public const POSTS_PER_PAGE = 6;

    public const RELATED_POSTS = 3;

    // All stories: /blog
    public function index(Request $request): View
    {
        return $this->overview($request, null);
    }

    // One category: /blog/category/impact-report
    public function category(Request $request, BlogCategory $category): View
    {
        return $this->overview($request, $category);
    }

    // One post: /blog/how-25-removed-10-kg-of-plastic
    public function show(BlogPost $post): View
    {
        abort_unless($post->isPublished(), 404);

        return view('blog.show', [
            'post' => $post->load('category'),
            'related' => self::relatedPosts($post),
            'isPreview' => false,
        ]);
    }

    /**
     * "Keep reading": newest posts from the same category first, then other posts.
     *
     * @return Collection<int, BlogPost>
     */
    public static function relatedPosts(BlogPost $post): Collection
    {
        $sameCategory = BlogPost::published()
            ->with('category')
            ->whereKeyNot($post->id)
            ->where('blog_category_id', $post->blog_category_id)
            ->latest('published_at')
            ->limit(self::RELATED_POSTS)
            ->get();

        $missing = self::RELATED_POSTS - $sameCategory->count();

        if ($missing === 0) {
            return $sameCategory;
        }

        $others = BlogPost::published()
            ->with('category')
            ->whereKeyNot($post->id)
            ->whereNotIn('id', $sameCategory->modelKeys())
            ->latest('published_at')
            ->limit($missing)
            ->get();

        return $sameCategory->concat($others);
    }

    private function overview(Request $request, ?BlogCategory $category): View
    {
        $sort = $request->query('sort') === 'oldest' ? 'oldest' : 'newest';

        $posts = BlogPost::published()
            ->with('category')
            ->when($category, fn ($query) => $query->where('blog_category_id', $category->id))
            ->orderByDesc('is_featured')
            ->orderBy('published_at', $sort === 'oldest' ? 'asc' : 'desc')
            ->paginate(self::POSTS_PER_PAGE)
            ->withQueryString();

        return view('blog.index', [
            'category' => $category,
            'categories' => BlogCategory::orderBy('id')->get(),
            'posts' => $posts,
            'sort' => $sort,
        ]);
    }
}
