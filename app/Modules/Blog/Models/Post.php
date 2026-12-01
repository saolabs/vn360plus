<?php

namespace App\Modules\Blog\Models;

use App\Support\SiteSettings;
use App\Modules\Comments\Models\Comment;
use App\Modules\BlogPortal\Models\Folder;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Saola\Core\Models\Model;

class Post extends Model
{
    use SoftDeletes;

    public const VISIBILITY_PUBLIC = 'public';

    public const VISIBILITY_FRIENDS = 'friends';

    public const VISIBILITY_PRIVATE = 'private';

    /** Chỉ bạn bè mà chủ blog xếp vào nhóm đó (bảng friend_circles). */
    public const VISIBILITY_FAMILY = 'family';

    public const VISIBILITY_CLOSE = 'close';

    public const VISIBILITIES = ['public', 'friends', 'family', 'close', 'private'];

    public const CIRCLE_VISIBILITIES = ['family', 'close'];

    protected $table = 'posts';

    protected $deleteMode = 'soft';

    protected static function booted(): void
    {
        $invalidate = fn (self $post) => app(BlogPortalService::class)->invalidateUserBlog((int) $post->user_id);
        static::deleted($invalidate);
        static::restored($invalidate);
    }

    protected $fillable = [
        'user_id',
        'quoted_post_id',
        'folder_id',
        'title',
        'slug',
        'content_html',
        'content_blocks',
        'excerpt',
        'visibility',
        'mood',
        'allow_comments',
        'is_highlighted',
        'view_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'allow_comments' => 'boolean',
            'is_highlighted' => 'boolean',
            'content_blocks' => 'array',
            'view_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class, 'folder_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tag', 'post_id', 'tag_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id')->oldest('id');
    }

    public function scopeVisibleTo(Builder $query, ?User $viewer): Builder
    {
        // Bài hẹn giờ chỉ chủ blog thấy cho tới giờ đăng.
        if (! $viewer) {
            return $query->where('visibility', self::VISIBILITY_PUBLIC)->where('published_at', '<=', now());
        }

        $viewerId = (int) $viewer->getKey();
        $friendIds = app(FriendServiceInterface::class)->friendIds($viewerId);

        return $query->where(function (Builder $q) use ($viewerId, $friendIds): void {
            $q->where('user_id', $viewerId)
                ->orWhere(function (Builder $published) use ($viewerId, $friendIds): void {
                    $published->where('published_at', '<=', now())
                        ->where(function (Builder $audience) use ($viewerId, $friendIds): void {
                            $audience->where('visibility', self::VISIBILITY_PUBLIC)
                                ->orWhere(function (Builder $friendsQuery) use ($friendIds): void {
                                    $friendsQuery->where('visibility', self::VISIBILITY_FRIENDS)
                                        ->whereIn('user_id', $friendIds);
                                })
                                ->orWhere(function (Builder $circle) use ($viewerId, $friendIds): void {
                                    $circle->whereIn('visibility', self::CIRCLE_VISIBILITIES)
                                        ->whereIn('user_id', $friendIds)
                                        ->whereExists(fn ($sub) => $sub->selectRaw('1')->from('friend_circles')
                                            ->whereColumn('friend_circles.user_id', 'posts.user_id')
                                            ->whereColumn('friend_circles.circle', 'posts.visibility')
                                            ->where('friend_circles.friend_id', $viewerId));
                                });
                        });
                });
        });
    }

    public function isScheduled(): bool
    {
        return (bool) $this->published_at?->isFuture();
    }

    public function url(): string
    {
        $username = $this->user?->username ?? 'user';

        return '/'.$username.'/blog/'.$this->getKey().'-'.$this->slug;
    }

    public function moodLabel(): string
    {
        if (! $this->mood) {
            return '';
        }

        return (string) (config('yahoo360.moods.'.$this->mood) ?? $this->mood);
    }

    public function visibilityLabel(): string
    {
        return match ($this->visibility) {
            self::VISIBILITY_FRIENDS => trans('y360.blog.visibility_friends'),
            self::VISIBILITY_FAMILY => trans('y360.blog.visibility_family'),
            self::VISIBILITY_CLOSE => trans('y360.blog.visibility_close'),
            self::VISIBILITY_PRIVATE => trans('y360.blog.visibility_private'),
            default => trans('y360.blog.visibility_public'),
        };
    }

    /** Ảnh đầu tiên trong bài, dùng làm ảnh khi chia sẻ liên kết. */
    public function coverUrl(): string
    {
        preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', (string) $this->content_html, $m);

        return html_entity_decode($m[1] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public function toSummaryArray(): array
    {
        $author = $this->user;
        $folder = $this->relationLoaded('folder') ? $this->folder : null;

        return [
            'id' => (int) $this->getKey(),
            'user_id' => (int) $this->user_id,
            'folder_id' => $this->folder_id ? (int) $this->folder_id : 0,
            'folder_name' => (string) ($folder?->name ?? ''),
            'folder_slug' => (string) ($folder?->slug ?? ''),
            'title' => (string) $this->title,
            'slug' => (string) $this->slug,
            'excerpt' => (string) $this->excerpt,
            'excerpt_html' => \App\Support\Emoticons::text($this->excerpt),
            'visibility' => (string) $this->visibility,
            'visibility_label' => $this->visibilityLabel(),
            'mood' => $this->moodLabel(),
            // Nhãn tâm trạng kết thúc bằng biểu tượng, ví dụ "Vui vẻ 😊".
            'mood_icon' => $this->mood ? (string) Str::afterLast($this->moodLabel(), ' ') : '',
            'comment_count' => (int) ($this->comments_count ?? 0),
            'view_count' => (int) $this->view_count,
            'allow_comments' => (bool) $this->allow_comments,
            'is_highlighted' => (bool) $this->is_highlighted,
            'published_label' => SiteSettings::date($this->published_at ?? $this->created_at, true),
            'published_day' => SiteSettings::date($this->published_at ?? $this->created_at),
            'is_scheduled' => $this->isScheduled(),
            'url' => $this->url(),
            'edit_url' => '/blog/'.$this->getKey().'/sua',
            'author_name' => $author?->effectiveDisplayName() ?? '',
            'author_username' => (string) ($author?->username ?? ''),
            'author_url' => $author ? '/'.$author->username : '/',
            'tags' => $this->relationLoaded('tags')
                ? $this->tags->map(fn (Tag $tag) => ['name' => (string) $tag->name, 'slug' => (string) $tag->slug])->values()->all()
                : [],
        ];
    }
}
