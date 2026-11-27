<?php

namespace App\Modules\Blog\Services;

use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Models\Tag;
use App\Modules\Blog\Repositories\PostRepositoryInterface;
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
    ) {
        $this->repository = $repo;
        parent::__construct();
    }

    public function createPost(User $author, array $data): Post
    {
        $cleanHtml = $this->sanitizer->clean((string) $data['content_html']);
        $slug = Str::slug((string) $data['title']) ?: 'bai-viet';

        /** @var Post $post */
        $post = $this->repo->create([
            'user_id' => $author->getKey(),
            'title' => trim((string) $data['title']),
            'slug' => substr($slug, 0, 200),
            'content_html' => $cleanHtml,
            'excerpt' => $this->sanitizer->excerpt($cleanHtml),
            'visibility' => (string) ($data['visibility'] ?? Post::VISIBILITY_PUBLIC),
            'mood' => ! empty($data['mood']) ? (string) $data['mood'] : null,
            'allow_comments' => (bool) ($data['allow_comments'] ?? true),
            'view_count' => 0,
            'published_at' => now(),
        ]);

        $this->syncTags($post, (string) ($data['tags'] ?? ''));

        return $post->load(['user', 'tags']);
    }

    public function updatePost(Post $post, array $data): Post
    {
        $cleanHtml = $this->sanitizer->clean((string) $data['content_html']);
        $slug = Str::slug((string) $data['title']) ?: 'bai-viet';

        $post->update([
            'title' => trim((string) $data['title']),
            'slug' => substr($slug, 0, 200),
            'content_html' => $cleanHtml,
            'excerpt' => $this->sanitizer->excerpt($cleanHtml),
            'visibility' => (string) ($data['visibility'] ?? Post::VISIBILITY_PUBLIC),
            'mood' => ! empty($data['mood']) ? (string) $data['mood'] : null,
            'allow_comments' => (bool) ($data['allow_comments'] ?? false),
        ]);

        $this->syncTags($post, (string) ($data['tags'] ?? ''));

        return $post->fresh(['user', 'tags']);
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

    public function paginateForAuthor(User $author, ?User $viewer, ?string $tagSlug = null, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repo->paginateForAuthor($author, $viewer, $tagSlug, $perPage);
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
}
