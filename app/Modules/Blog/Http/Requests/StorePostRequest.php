<?php

namespace App\Modules\Blog\Http\Requests;

use App\Modules\Blog\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $moods = array_keys(config('yahoo360.moods', []));

        return [
            'title' => ['required', 'string', 'max:200'],
            'content_html' => ['required_without:content_blocks', 'nullable', 'string', 'max:100000'],
            'content_blocks' => ['nullable'],
            'editor_mode' => ['nullable', Rule::in(['blocks', 'html'])],
            'folder_id' => ['nullable', 'integer'],
            'quoted_post_id' => ['nullable', 'integer'],
            'visibility' => ['required', Rule::in(Post::VISIBILITIES)],
            'mood' => ['nullable', 'string', Rule::in($moods)],
            'tags' => ['nullable', 'string', 'max:255'],
            'allow_comments' => ['nullable', 'boolean'],
            'is_highlighted' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
