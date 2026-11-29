<?php

namespace App\Modules\Blog\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Models\Tag;
use App\Modules\Blog\Repositories\PostRepositoryInterface;
use App\Modules\BlogPortal\Models\Folder;
use App\Modules\BlogPortal\Services\BlockDocumentService;
use App\Modules\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Saola\Core\Services\ModuleService;

class PostService extends ModuleService implements PostServiceInterface
{
    public function __construct(
        private PostRepositoryInterface $repo,
        private HtmlSanitizer $sanitizer,
        private BlockDocumentService $blocks,
    ) {
        $this->repository = $repo;
        parent::__construct();
    }

    public function createPost(User $author, array $data): Post
    {
        [$cleanHtml, $normalizedBlocks] = $this->resolveBodyContent($data);
        $folderId = $this->resolveOwnedFolderId($author, $data['folder_id'] ?? null);
        $slug = Str::slug((string) $data['title']) ?: 'bai-viet';

        /** @var Post $post */
        $post = $this->repo->create([
            'user_id' => $author->getKey(),
            'quoted_post_id' => $data['quoted_post_id'] ?? null,
            'folder_id' => $folderId,
            'title' => trim((string) $data['title']),
            'slug' => substr($slug, 0, 200),
            'content_html' => $cleanHtml,
            'content_blocks' => $normalizedBlocks,
            'excerpt' => $this->sanitizer->excerpt($cleanHtml),
            'visibility' => (string) ($data['visibility'] ?? Post::VISIBILITY_PUBLIC),
            'mood' => ! empty($data['mood']) ? (string) $data['mood'] : null,
            'allow_comments' => (bool) ($data['allow_comments'] ?? true),
            'is_highlighted' => (bool) ($data['is_highlighted'] ?? false),
            'view_count' => 0,
            'published_at' => ($data['published_at'] ?? null) ?: now(),
        ]);

        $this->syncTags($post, (string) ($data['tags'] ?? ''));

        return $post->load(['user', 'tags', 'folder']);
    }

    public function updatePost(Post $post, array $data): Post
    {
        [$cleanHtml, $normalizedBlocks] = $this->resolveBodyContent($data);
        $folderId = array_key_exists('folder_id', $data)
            ? $this->resolveOwnedFolderId($post->user, $data['folder_id'])
            : $post->folder_id;
        $slug = Str::slug((string) $data['title']) ?: 'bai-viet';

        $post->update([
            'published_at' => ($data['published_at'] ?? null) ?: $post->published_at,
            'folder_id' => $folderId,
            'title' => trim((string) $data['title']),
            'slug' => substr($slug, 0, 200),
            'content_html' => $cleanHtml,
            'content_blocks' => $normalizedBlocks,
            'excerpt' => $this->sanitizer->excerpt($cleanHtml),
            'visibility' => (string) ($data['visibility'] ?? Post::VISIBILITY_PUBLIC),
            'mood' => ! empty($data['mood']) ? (string) $data['mood'] : null,
            'allow_comments' => (bool) ($data['allow_comments'] ?? false),
            'is_highlighted' => array_key_exists('is_highlighted', $data) ? (bool) $data['is_highlighted'] : $post->is_highlighted,
        ]);

        $this->syncTags($post, (string) ($data['tags'] ?? ''));

        return $post->fresh(['user', 'tags', 'folder']);
    }

    public function deletePost(Post $post): void
    {
        $post->delete();
    }

    public function findPost(int $id): ?Post
    {
        return $this->repo->findById($id);
    }

    public function latestPublicPosts(int $limit = 10): array
    {
        return $this->repo->latestPublic($limit)
            ->map(fn (Post $post) => $post->toSummaryArray())
            ->values()
            ->all();
    }

    public function recentVisibleForProfile(User $author, ?User $viewer, int $limit = 5): array
    {
        return $this->repo->recentVisibleForUser($author, $viewer, $limit)
            ->map(fn (Post $post) => $post->toSummaryArray())
            ->values()
            ->all();
    }

    public function paginateForAuthor(User $author, ?User $viewer, ?string $tagSlug = null, int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        return $this->repo->paginateForAuthor($author, $viewer, $tagSlug, $perPage, $filters);
    }

    public function publicForRss(User $author, int $limit = 20): Collection
    {
        return $this->repo->publicForRss($author, $limit);
    }

    public function recentVisibleForFeed(array $authorIds, User $viewer, int $limit = 30): Collection
    {
        return $this->repo->recentVisibleForUsers($authorIds, $viewer, $limit);
    }

    public function visibleTagsForAuthor(User $author, ?User $viewer): array
    {
        return $this->repo->visibleTagsForAuthor($author, $viewer);
    }

    public function moodOptions(): array
    {
        $options = [];
        foreach (config('yahoo360.moods', []) as $key => $label) {
            $options[] = ['key' => $key, 'label' => $label];
        }

        return $options;
    }

    private function syncTags(Post $post, string $rawTags): void
    {
        $parts = array_filter(array_map('trim', explode(',', $rawTags)), fn (string $t) => $t !== '');
        $tagIds = [];

        foreach (array_slice($parts, 0, 10) as $name) {
            $name = mb_substr($name, 0, 50);
            $slug = Str::slug($name);
            if ($slug === '') {
                continue;
            }
            $tag = Tag::query()->firstOrCreate(
                ['slug' => substr($slug, 0, 60)],
                ['name' => $name]
            );
            $tagIds[] = $tag->getKey();
        }

        $post->tags()->sync(array_values(array_unique($tagIds)));
    }

    /**
     * @return array{0: string, 1: ?array<string, mixed>}
     */
    private function resolveBodyContent(array $data): array
    {
        $mode = (string) ($data['editor_mode'] ?? '');
        $rawBlocks = $data['content_blocks'] ?? null;

        if ($mode !== 'html' && $rawBlocks !== null && $rawBlocks !== '') {
            $normalized = $this->blocks->normalizeDocument($rawBlocks);
            if ($normalized['blocks'] !== []) {
                return [$this->blocks->renderToSafeHtml($normalized), $normalized];
            }
        }

        $cleanHtml = $this->sanitizer->clean((string) ($data['content_html'] ?? ''));

        return [$cleanHtml, null];
    }

    private function resolveOwnedFolderId(?User $author, mixed $rawFolderId): ?int
    {
        if (! $author || ! is_numeric($rawFolderId) || (int) $rawFolderId <= 0) {
            return null;
        }

        $folder = Folder::query()
            ->where('id', (int) $rawFolderId)
            ->whereHas('blog', fn ($q) => $q->where('user_id', $author->getKey()))
            ->first();

        return $folder ? (int) $folder->getKey() : null;
    }

    // ── Khu quản trị ────────────────────────────────────────────────────────

    /** Bài riêng tư là nhật ký của tác giả: không hiện trong kiểm duyệt. */
    public function adminQuery(Request $request): Builder
    {
        return Post::query()->where('visibility', '!=', Post::VISIBILITY_PRIVATE);
    }

    public function adminVisibility(Post $post, Request $request): string
    {
        return $post->visibilityLabel();
    }

    public function adminAuthor(Post $post, Request $request): string
    {
        return (string) ($post->user?->username ?? '');
    }
}
