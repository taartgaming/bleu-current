<?php

namespace App\Http\Requests\Admin;

use App\Services\BlogImageStore;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'role_id' => ['required', 'integer', Rule::exists('roles', 'id')],
            'business_id' => ['nullable', 'integer', Rule::exists('businesses', 'id')],
            'email_verified' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.BlogImageStore::MAX_KILOBYTES],
            'remove_avatar' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'Another user already uses this email address.',
            'avatar.image' => 'The profile picture must be a JPG, PNG or WebP picture.',
            'avatar.uploaded' => 'The profile picture could not be uploaded. The file may be bigger than the server allows (see upload_max_filesize in php.ini).',
            'avatar.max' => 'The profile picture can be at most 10 MB.',
        ];
    }
}
