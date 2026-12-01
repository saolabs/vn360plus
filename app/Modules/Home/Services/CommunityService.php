<?php

namespace App\Modules\Home\Services;

use App\Support\SiteSettings;
use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Models\Tag;
use App\Modules\BlogPortal\Models\Blog;
use App\Modules\Comments\Models\Comment;
use App\Modules\BlogPortal\Models\MediaAsset;
use App\Modules\Home\Models\CommunityPick;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Dữ liệu trang Cộng đồng, theo trang chủ 360° Plus 2009. Mọi truy vấn đi qua visibleTo(null):
 * chỉ bài công khai đã tới giờ đăng, kể cả khi người xem đã đăng nhập.
 */
class CommunityService
{
    public const SEARCH_TYPES = [
        'post' => 'Bài viết',
        'blog' => 'Tên blog',
        'image' => 'Hình ảnh',
        'nickname' => 'Nickname',
    ];

    public function pageData(): array
    {
        $ranked = $this->rankedPosts();

        return [
            'dailyBlogs' => $this->dailyBlogs($ranked),
            'notices' => $this->notices(),
            'hotTopics' => $this->hotTopics(),
            'featuredBloggers' => $this->featuredBloggers($ranked),
            'latestPosts' => $this->publicPosts()->orderByDesc('published_at')->orderByDesc('id')->limit(8)->get()
                ->map(fn (Post $p) => $this->postCard($p))->all(),
        ];
    }

    public function search(string $query, string $type): array
    {
        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $query).'%';
        // whereLike: không phân biệt hoa thường (ILIKE trên PostgreSQL, vốn coi "\" là ký tự thoát).
        $match = fn (string $column) => fn ($q) => $q->orWhereLike($column, $like);

        return match ($type) {
            'blog' => Blog::query()->with('user')
                ->where(fn ($q) => $match('title')($match('slug')($q)))
                ->limit(20)->get()
                ->map(fn (Blog $b) => $this->personCard($b->user, $b))->all(),
            'nickname' => User::query()
                ->where(fn ($q) => $match('username')($match('display_name')($q)))
                ->limit(20)->get()
                ->map(fn (User $u) => $this->personCard($u))->all(),
            'image' => MediaAsset::query()->with(['blog.user'])->where('kind', 'photo')->whereNotNull('blog_id')
                ->whereNotExists(fn ($q) => $q->selectRaw('1')->from('album_settings')
                    ->whereColumn('album_settings.blog_id', 'media_assets.blog_id')->whereColumn('album_settings.name', 'media_assets.album'))
                ->where(fn ($q) => $match('caption')($match('album')($q)))
                ->latest('id')->limit(24)->get()
                ->map(fn (MediaAsset $m) => [
                    'key' => 'img-'.$m->getKey(),
                    'title' => (string) ($m->caption ?: $m->album),
                    'subtitle' => (string) ($m->blog?->title ?? ''),
                    'image' => $m->url(),
                    'url' => '/'.($m->blog?->slug ?? '').'/album',
                ])->all(),
            default => $this->publicPosts()
                ->where(fn ($q) => $match('title')($match('excerpt')($q)))
                ->orderByDesc('published_at')->limit(20)->get()
                ->map(fn (Post $p) => [
                    'key' => 'post-'.$p->getKey(),
                    'title' => (string) $p->title,
                    'subtitle' => ($p->user?->effectiveDisplayName() ?? '').' · '.$p->excerpt,
                    'image' => '',
                    'url' => $p->url(),
                ])->all(),
        };
    }

    private function publicPosts(): Builder
    {
        return Post::query()->with('user')->withCount('comments')->visibleTo(null);
    }

    /**
     * Bài công khai trong kỳ xét, bài sôi nổi đứng trước: lượt xem (có trần) + 5 × người bình luận khác tác giả.
     * ponytail: tính trong PHP trên toàn bộ bài của kỳ; đông bài thì chuyển sang bảng tính định kỳ.
     */
    private function rankedPosts(): Collection
    {
        $rules = config('yahoo360.featured');
        $posts = $this->publicPosts()->where('published_at', '>=', now()->subDays($rules['days']))
            ->orderByDesc('published_at')->orderByDesc('id')->get();
        $commenters = Comment::query()->join('posts', 'posts.id', '=', 'comments.post_id')
            ->whereIn('comments.post_id', $posts->modelKeys())->whereColumn('comments.user_id', '!=', 'posts.user_id')
            ->groupBy('comments.post_id')->selectRaw('comments.post_id as post_id, count(distinct comments.user_id) as total')
            ->pluck('total', 'post_id');

        return $posts->each(function (Post $p) use ($rules, $commenters): void {
            $p->setAttribute('commenters', (int) ($commenters[$p->getKey()] ?? 0));
            $p->setAttribute('counted_views', min((int) $p->view_count, $rules['view_limit']));
            $p->setAttribute('score', $p->counted_views + 5 * $p->commenters);
        })->sortByDesc('score')->values();
    }

    /** Tối đa 5 bài, mỗi blogger một bài; bài có ảnh đứng trước cho khung trình chiếu. */
    private function dailyBlogs(Collection $ranked): array
    {
        $withImageFirst = $ranked->sortByDesc(fn (Post $p) => str_contains((string) $p->content_html, 'src="/storage/'))->values();

        return $withImageFirst->unique('user_id')
            ->concat($withImageFirst)->unique('id')
            ->take(5)->values()
            ->map(function (Post $p, int $i) {
                preg_match('~<img[^>]+src="(/storage/[^"]+)"~', (string) $p->content_html, $m);

                return [
                    ...$this->postCard($p),
                    'index' => $i + 1,
                    'image' => $m[1] ?? $p->user?->avatarUrl() ?? '',
                ];
            })->all();
    }

    private function notices(): array
    {
        return CommunityPick::query()->where('kind', CommunityPick::NOTICE)->latest('id')->limit(4)->get()
            ->map(fn (CommunityPick $n) => [
                'id' => (int) $n->getKey(),
                'title' => (string) $n->title,
                'body' => (string) $n->body,
                'url' => (string) $n->url,
                'date' => SiteSettings::date($n->created_at),
            ])->all();
    }

    /** Hai thẻ được nhiều bài công khai dùng nhất trong 60 ngày, kèm các blogger đã viết. */
    private function hotTopics(): array
    {
        $recent = fn ($q) => $q->visibleTo(null)->where('published_at', '>=', now()->subDays(60));

        return Tag::query()->whereHas('posts', $recent)->withCount(['posts' => $recent])
            ->orderByDesc('posts_count')->orderBy('name')->limit(2)->get()
            ->map(fn (Tag $tag) => [
                'slug' => (string) $tag->slug,
                'name' => (string) $tag->name,
                'count' => (int) $tag->posts_count,
                'posts' => $this->publicPosts()
                    ->whereHas('tags', fn ($q) => $q->whereKey($tag->getKey()))
                    ->orderByDesc('published_at')->limit(20)->get()
                    ->unique('user_id')->take(6)->values()
                    ->map(fn (Post $p) => [
                        ...$this->postCard($p),
                    ])->all(),
            ])->all();
    }

    /** Blog biên tập viên chọn đứng trước; còn chỗ thì lấy blogger đạt đủ tiêu chí, ai sôi nổi hơn đứng trước. */
    private function featuredBloggers(Collection $ranked): array
    {
        $rules = config('yahoo360.featured');
        $picked = CommunityPick::query()->where('kind', CommunityPick::FEATURED)->latest('id')->pluck('user_id');
        $qualified = $ranked->groupBy('user_id')
            ->filter(fn (Collection $posts) => $posts->count() >= $rules['min_posts']
                && $posts->sum('commenters') >= $rules['min_commenters']
                && $posts->sum('counted_views') >= $rules['min_views']
                && (! $rules['profile_complete'] || ($posts->first()->user?->avatar_path && $posts->first()->user?->tagline)))
            ->sortByDesc(fn (Collection $posts) => $posts->sum('score'))->keys();

        $ids = $picked->concat($qualified)->unique()->take($rules['show'])->values();
        $cards = $this->cards($ids);

        return $ids->map(fn ($id) => $cards[$id] ?? null)->filter()->values()->all();
    }

    /** @return array<int, array> thẻ người dùng theo id */
    private function cards(Collection $ids): array
    {
        $users = User::query()->whereKey($ids->all())->get();
        $blogs = Blog::query()->whereIn('user_id', $ids->all())->get()->keyBy('user_id');

        return $users->mapWithKeys(fn (User $u) => [$u->getKey() => $this->personCard($u, $blogs->get($u->getKey()))])->all();
    }

    private function personCard(?User $user, ?Blog $blog = null): array
    {
        $slug = (string) ($blog?->slug ?? $user?->username ?? '');

        return [
            'key' => 'user-'.($user?->getKey() ?? 0),
            'title' => (string) ($user?->effectiveDisplayName() ?? ''),
            'subtitle' => (string) ($blog?->title ?: $user?->effectiveBlogTitle()),
            'tagline' => (string) ($user?->tagline ?? ''),
            'image' => (string) ($user?->avatarUrl() ?? ''),
            'url' => '/'.$slug,
        ];
    }

    private function postCard(Post $post): array
    {
        return [
            'id' => (int) $post->getKey(),
            'title' => (string) $post->title,
            'excerpt_html' => \App\Support\Emoticons::text($post->excerpt),
            'url' => $post->url(),
            'author_name' => (string) ($post->user?->effectiveDisplayName() ?? ''),
            'author_url' => $post->user ? '/'.$post->user->username : '/',
            'avatar' => (string) ($post->user?->smallAvatarUrl() ?? ''),
            'time_label' => SiteSettings::date($post->published_at ?? $post->created_at),
        ];
    }
}
