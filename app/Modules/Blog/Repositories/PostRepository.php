<?php

namespace App\Modules\Blog\Repositories;

use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Models\Tag;
use App\Modules\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Saola\Core\Database\Repositories\BaseRepository;

class PostRepository extends BaseRepository implements PostRepositoryInterface
{
    protected $model = Post::class;

    public function findById(int $id): ?Post
    {
        /** @var Post|null */
        return $this->query()->with(['user', 'tags', 'folder'])->find($id);
    }

    public function latestPublic(int $limit = 10): Collection
    {
        return $this->query()
            ->with(['user', 'tags', 'folder'])
            ->visibleTo(null)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function recentVisibleForUser(User $author, ?User $viewer, int $limit = 5): Collection
    {
        return $this->query()
            ->with(['user', 'tags', 'folder'])
            ->withCount('comments')
            ->where('user_id', $author->getKey())
            ->visibleTo($viewer)
            ->orderByDesc('is_highlighted')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function paginateForAuthor(User $author, ?User $viewer, ?string $tagSlug = null, int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        $query = $this->query()
            ->with(['user', 'tags', 'folder'])
            ->where('user_id', $author->getKey())
            ->visibleTo($viewer)
            ->orderByDesc('is_highlighted')
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($tagSlug !== null && $tagSlug !== '') {
            $query->whereHas('tags', fn ($q) => $q->where('slug', $tagSlug));
        }

        if (! empty($filters['folder'])) {
            $folderSlug = (string) $filters['folder'];
            $query->whereHas('folder', fn ($q) => $q->where('slug', $folderSlug));
        }

        if (! empty($filters['month']) && preg_match('/^(\d{4})-(\d{2})$/', (string) $filters['month'], $m)) {
            $start = sprintf('%s-%s-01 00:00:00', $m[1], $m[2]);
            $end = date('Y-m-t 23:59:59', strtotime($start));
            $query->whereBetween('published_at', [$start, $end]);
        }

        if (! empty($filters['q'])) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], (string) $filters['q']).'%';
            $query->where(function ($q) use ($term): void {
                $q->whereLike('title', $term)->orWhereLike('excerpt', $term);
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function publicForRss(User $author, int $limit = 20): Collection
    {
        return $this->query()
            ->with(['user', 'tags'])
            ->where('user_id', $author->getKey())
            ->visibleTo(null)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function recentVisibleForUsers(array $authorIds, ?User $viewer, int $limit = 30): Collection
    {
        if ($authorIds === []) {
            return new Collection;
        }

        return $this->query()
            ->with(['user', 'tags'])
            ->whereIn('user_id', $authorIds)
            ->visibleTo($viewer)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function visibleTagsForAuthor(User $author, ?User $viewer): array
    {
        $visiblePostIds = $this->query()
            ->where('user_id', $author->getKey())
            ->visibleTo($viewer)
            ->pluck('id');

        if ($visiblePostIds->isEmpty()) {
            return [];
        }

        return Tag::query()
            ->whereHas('posts', fn ($q) => $q->whereIn('posts.id', $visiblePostIds))
            ->orderBy('name')
            ->get(['name', 'slug'])
            ->map(fn (Tag $tag) => ['name' => (string) $tag->name, 'slug' => (string) $tag->slug])
            ->values()
            ->all();
    }
}
