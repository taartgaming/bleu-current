<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogCategoryRequest;
use App\Models\BlogCategory;
use App\Services\BlogImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    public function __construct(private BlogImageStore $images) {}

    // List of categories with the "New category" panel next to it.
    public function index(): View
    {
        return $this->page(new BlogCategory(['illustration' => 'beach']));
    }

    // Same page, with the panel filled in for the chosen category.
    public function edit(BlogCategory $category): View
    {
        return $this->page($category);
    }

    public function store(BlogCategoryRequest $request): RedirectResponse
    {
        $category = new BlogCategory;
        $this->fillCategory($category, $request);
        $category->save();

        return redirect()->route('admin.categories.index')->with('status', "Category “{$category->name}” created.");
    }

    public function update(BlogCategoryRequest $request, BlogCategory $category): RedirectResponse
    {
        $this->fillCategory($category, $request);
        $category->save();

        return redirect()->route('admin.categories.index')->with('status', "Category “{$category->name}” saved.");
    }

    public function destroy(BlogCategory $category): RedirectResponse
    {
        // Posts need a category, so only empty categories can be removed.
        if ($category->posts()->exists()) {
            return redirect()->route('admin.categories.index')
                ->withErrors(['category' => "“{$category->name}” still has posts. Move them to another category first."]);
        }

        if ($category->thumbnail) {
            Storage::disk('public')->delete($category->thumbnail);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Category deleted.');
    }

    private function fillCategory(BlogCategory $category, BlogCategoryRequest $request): void
    {
        $category->fill($request->safe()->only(['name', 'slug', 'description', 'illustration']));

        if ($request->boolean('remove_thumbnail') && $category->thumbnail) {
            Storage::disk('public')->delete($category->thumbnail);
            $category->thumbnail = null;
        }

        if ($request->hasFile('thumbnail')) {
            if ($category->thumbnail) {
                Storage::disk('public')->delete($category->thumbnail);
            }

            $category->thumbnail = $this->images->store($request->file('thumbnail'), 'blog/categories', 800);
        }
    }

    private function page(BlogCategory $category): View
    {
        return view('admin.categories.index', [
            'categories' => BlogCategory::withCount('posts')->orderBy('name')->get(),
            'category' => $category,
        ]);
    }
}
