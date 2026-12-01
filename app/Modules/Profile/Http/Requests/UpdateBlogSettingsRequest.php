<?php

namespace App\Modules\Profile\Http\Requests;

use App\Modules\Blog\Models\Post;
use App\Support\Images;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $user = $this->user()?->fresh();
        $plusEnabled = $this->boolean('is_plus') || ($user && $user->is_plus);

        $allowedThemes = [];
        foreach (config('yahoo360.themes', []) as $key => $meta) {
            if (! ($meta['plus'] ?? false) || $plusEnabled) {
                $allowedThemes[] = $key;
            }
        }

        $layouts = array_keys(config('yahoo360.blog_layouts', []));
        $portalLayouts = array_keys(config('yahoo360.portal_layouts', []));
        $fonts = array_keys(config('yahoo360.blog_fonts', []));
        $patterns = array_keys(config('yahoo360.blog_bg_patterns', []));
        $perPageOptions = config('yahoo360.posts_per_page_options', [5, 10, 15, 20]);

        return [
            'blog_slug' => ['nullable', 'string', 'max:64'],
            'blog_title' => ['nullable', 'string', 'max:120'],
            'blog_description' => ['nullable', 'string', 'max:300'],
            'blog_signature' => ['nullable', 'string', 'max:300'],
            'theme' => ['required', 'string', Rule::in($allowedThemes)],
            'blog_layout' => ['nullable', 'string', Rule::in($layouts)],
            'layout_preset' => ['nullable', 'string', Rule::in($portalLayouts)],
            'blog_font' => ['required', 'string', Rule::in($fonts)],
            'blog_bg_pattern' => ['required', 'string', Rule::in($patterns)],
            'posts_per_page' => ['required', 'integer', Rule::in($perPageOptions)],
            'default_visibility' => ['required', Rule::in(Post::VISIBILITIES)],
            'default_allow_comments' => ['nullable', 'boolean'],
            'is_plus' => ['nullable', 'boolean'],
            'header_image' => ['nullable', ...Images::rules()],
            'remove_header_image' => ['nullable', 'boolean'],
            'show_blast' => ['nullable', 'boolean'],
            'show_about' => ['nullable', 'boolean'],
            'show_friends' => ['nullable', 'boolean'],
            'show_visitors' => ['nullable', 'boolean'],
            'show_lists' => ['nullable', 'boolean'],
            'show_tags' => ['nullable', 'boolean'],
            'show_custom_box' => ['nullable', 'boolean'],
            'custom_box_title' => ['nullable', 'string', 'max:80'],
            'custom_box_content' => ['nullable', 'string', 'max:1000'],
            'music_title' => ['nullable', 'string', 'max:120'],
            'music_url' => ['nullable', 'url:http,https', 'max:500'],
        ];
    }
}
