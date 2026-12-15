<?php

namespace App\Http\Requests\Admin;

use App\Models\BlogPost;
use App\Services\BlogImageStore;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title'))),
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blog_posts', 'slug')->ignore($post)],
            'blog_category_id' => ['required', 'integer', 'exists:blog_categories,id'],
            'excerpt' => ['nullable', 'string', 'max:160'],
            'body' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(BlogPost::STATUSES)],
            // "now" or "later", from the two choices in the Publish panel.
            'publish_when' => ['nullable', Rule::in(['now', 'later'])],
            'published_at' => [
                'nullable',
                'required_if:publish_when,later',
                'date',
                // Scheduling for a moment that already passed would publish straight away by surprise.
                Rule::when($this->input('publish_when') === 'later' && $this->input('intent') === 'publish', 'after:now'),
            ],
            'is_featured' => ['boolean'],
            'illustration' => ['nullable', Rule::in(BlogPost::ILLUSTRATIONS)],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.BlogImageStore::MAX_KILOBYTES],
            'remove_hero_image' => ['nullable', 'boolean'],
            // Which top-bar button was used: "draft" (Save draft) or "publish" (Publish).
            'intent' => ['nullable', Rule::in(['draft', 'publish'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.unique' => 'Another post already uses this link. Change the title or edit the link.',
            'body.required' => 'Write some content before saving.',
            'hero_image.uploaded' => 'The hero image could not be uploaded. The file may be bigger than the server allows (see upload_max_filesize in php.ini).',
            'hero_image.max' => 'The hero image can be at most 10 MB.',
            'published_at.required_if' => 'Pick the day and time the post should appear, or choose "Right now".',
            'published_at.after' => 'The day and time you picked have already passed. Pick a later moment, or choose "Right now".',
        ];
    }
}
