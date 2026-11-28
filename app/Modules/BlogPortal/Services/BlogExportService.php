<?php

namespace App\Modules\BlogPortal\Services;

use App\Modules\Blog\Models\Post;
use App\Modules\BlogPortal\Models\Blog;
use App\Modules\BlogPortal\Models\MediaAsset;
use Illuminate\Support\Str;
use ZipArchive;

class BlogExportService
{
    public function __construct(private BlockDocumentService $blocks)
    {
    }

    /**
     * Đóng gói toàn bộ dữ liệu blog (JSON cấu hình, layout_schema, theme/CSS, bài viết HTML + Markdown) thành file ZIP.
     */
    public function buildArchive(Blog $blog): string
    {
        $blog->loadMissing(['user', 'activeTheme', 'modules', 'folders', 'guestbookEntries.author', 'favorites.targetBlog']);
        $user = $blog->user;

        $exportDir = storage_path('app/exports');
        if (! is_dir($exportDir)) {
            @mkdir($exportDir, 0755, true);
        }

        $zipPath = $exportDir.'/yahoo360-'.Str::slug($blog->slug).'-'.now()->format('Ymd-His').'-'.Str::random(6).'.zip';
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Không thể tạo tệp lưu trữ ZIP.');
        }

        $theme = $blog->activeTheme;
        $posts = Post::query()
            ->where('user_id', $blog->user_id)
            ->with(['folder', 'tags'])
            ->orderByDesc('published_at')
            ->get();

        $blasts = $user->blasts()->latest('id')->limit(200)->get();
        $assets = MediaAsset::query()->where('user_id', $blog->user_id)->latest('id')->get();

        $jsonFlags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

        $zip->addFromString('blog.json', json_encode([
            'exported_at' => now()->toIso8601String(),
            'platform' => 'Yahoo! 360° Plus on Saola Framework',
            'blog' => [
                'id' => $blog->getKey(),
                'slug' => $blog->slug,
                'title' => $blog->title,
                'subtitle' => $blog->subtitle,
                'profile_meta' => $blog->profile_meta,
                'layout_preset' => $blog->layout_preset,
                'pageview_count' => $blog->pageview_count,
                'audio_config' => $blog->audio_config,
            ],
            'owner' => [
                'username' => $user->username,
                'display_name' => $user->effectiveDisplayName(),
                'tagline' => $user->tagline,
                'about' => $user->about,
                'location' => $user->location,
                'is_plus' => (bool) $user->is_plus,
                'blog_signature' => $user->blog_signature,
            ],
        ], $jsonFlags));

        $zip->addFromString('layout_schema.json', json_encode($blog->layout_schema, $jsonFlags));

        $zip->addFromString('theme.json', json_encode([
            'base_preset_id' => $theme?->base_preset_id ?? 'classic',
            'design_tokens' => $theme?->design_tokens ?? [],
            'css_hash' => $theme?->css_hash ?? '',
        ], $jsonFlags));

        $zip->addFromString('custom.css', (string) ($theme?->raw_custom_css ?? ''));
        $zip->addFromString('sanitized_custom.css', (string) ($theme?->sanitized_css ?? ''));

        $zip->addFromString('modules.json', json_encode(
            $blog->modules->map(fn ($m) => [
                'module_key' => $m->module_key,
                'module_type' => $m->module_type,
                'title' => $m->title,
                'hide_title' => (bool) $m->hide_title,
                'is_visible' => (bool) $m->is_visible,
                'config' => $m->config,
            ])->values()->all(),
            $jsonFlags
        ));

        $zip->addFromString('folders.json', json_encode(
            $blog->folders->map(fn ($f) => [
                'id' => $f->getKey(),
                'name' => $f->name,
                'slug' => $f->slug,
                'description' => $f->description,
            ])->values()->all(),
            $jsonFlags
        ));

        $zip->addFromString('guestbook.json', json_encode(
            $blog->guestbookEntries->map(fn ($g) => [
                'id' => $g->getKey(),
                'author_username' => $g->author?->username ?? '',
                'content' => $g->content,
                'is_private' => (bool) $g->is_private,
                'created_at' => $g->created_at?->toIso8601String(),
            ])->values()->all(),
            $jsonFlags
        ));

        $zip->addFromString('favorite_blogs.json', json_encode(
            $blog->favorites->map(fn ($fav) => [
                'slug' => $fav->targetBlog?->slug ?? '',
                'title' => $fav->targetBlog?->title ?? '',
                'note' => $fav->note ?? '',
            ])->values()->all(),
            $jsonFlags
        ));

        $zip->addFromString('blasts.json', json_encode(
            $blasts->map(fn ($b) => $b->toViewArray())->values()->all(),
            $jsonFlags
        ));

        $zip->addFromString('media_assets.json', json_encode(
            $assets->map(fn ($a) => [
                'id' => $a->getKey(),
                'kind' => $a->kind,
                'url' => $a->url(),
                'mime_type' => $a->mime_type,
                'width' => $a->width,
                'height' => $a->height,
                'size_bytes' => $a->size_bytes,
                'sha256' => $a->sha256,
            ])->values()->all(),
            $jsonFlags
        ));

        $entriesIndex = [];
        foreach ($posts as $post) {
            $slug = Str::slug($post->slug ?: $post->title) ?: 'entry';
            $base = "entries/{$post->getKey()}-{$slug}";
            $entriesIndex[] = [
                'id' => $post->getKey(),
                'title' => $post->title,
                'slug' => $post->slug,
                'visibility' => $post->visibility,
                'mood' => $post->mood,
                'folder' => $post->folder?->name ?? null,
                'is_highlighted' => (bool) $post->is_highlighted,
                'tags' => $post->tags->pluck('name')->values()->all(),
                'published_at' => ($post->published_at ?? $post->created_at)?->toIso8601String(),
                'content_blocks' => $post->content_blocks,
            ];

            $zip->addFromString(
                "{$base}.html",
                "<!doctype html><html lang=\"vi\"><meta charset=\"utf-8\"><title>"
                .htmlspecialchars((string) $post->title, ENT_QUOTES, 'UTF-8')
                ."</title><body><article><h1>"
                .htmlspecialchars((string) $post->title, ENT_QUOTES, 'UTF-8')
                ."</h1>\n{$post->content_html}\n</article></body></html>"
            );

            $mdBody = is_array($post->content_blocks) && ! empty($post->content_blocks['blocks'])
                ? $this->blocks->toMarkdown($post->content_blocks)
                : strip_tags(str_replace(['<br>', '<br/>', '</p>'], ["\n", "\n", "\n\n"], (string) $post->content_html));
            $zip->addFromString("{$base}.md", "# {$post->title}\n\n{$mdBody}\n");
        }

        $zip->addFromString('entries/index.json', json_encode($entriesIndex, $jsonFlags));
        $zip->close();

        return $zipPath;
    }
}
