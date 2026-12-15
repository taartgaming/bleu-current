<?php

namespace App\Http\Requests\Admin;

use App\Models\BlogPost;
use App\Services\BlogImageStore;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('name'))),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('blog_categories', 'name')->ignore($category)],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blog_categories', 'slug')->ignore($category)],
            'description' => ['nullable', 'string', 'max:255'],
            'illustration' => ['required', Rule::in(BlogPost::ILLUSTRATIONS)],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.BlogImageStore::MAX_KILOBYTES],
            'remove_thumbnail' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'There is already a category with this name.',
            'thumbnail.image' => 'The thumbnail must be a JPG, PNG or WebP picture.',
            'thumbnail.uploaded' => 'The thumbnail could not be uploaded. The file may be bigger than the server allows (see upload_max_filesize in php.ini).',
            'thumbnail.max' => 'The thumbnail can be at most 10 MB.',
            'slug.unique' => 'Another category already uses this link. Change the name or edit the link.',
        ];
    }
}
