<?php

namespace App\Modules\Profile\Http\Requests;

use App\Modules\Blog\Services\VideoEmbed;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $user = $this->user()?->fresh();
        $allowedThemes = [];
        foreach (config('yahoo360.themes', []) as $key => $meta) {
            if (! ($meta['plus'] ?? false) || ($user && $user->is_plus)) {
                $allowedThemes[] = $key;
            }
        }

        return [
            'display_name' => ['required', 'string', 'max:80'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'about' => ['nullable', 'string', 'max:3000'],
            'show_online' => ['sometimes', 'boolean'],
            'intro_video' => ['nullable', 'string', 'max:200', function (string $attribute, mixed $value, \Closure $fail): void {
                if (VideoEmbed::id((string) $value) === '') {
                    $fail('Video giới thiệu phải là liên kết YouTube.');
                }
            }],
            'location' => ['nullable', 'string', 'max:100'],
            'birthday' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', Rule::in(['nam', 'nu', 'khac'])],
            'theme' => ['required', 'string', Rule::in($allowedThemes)],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'header_image' => ['nullable', 'image', 'max:4096'],
            'lists' => ['nullable', 'array'],
            'lists.*.title' => ['nullable', 'string', 'max:100'],
            'lists.*.items_text' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
