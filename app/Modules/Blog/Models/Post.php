<?php

namespace App\Modules\Blog\Models;

use App\Modules\Comments\Models\Comment;
use App\Modules\BlogPortal\Models\Folder;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Saola\Core\Models\Model;

class Post extends Model
{
    use SoftDeletes;

    public const VISIBILITY_PUBLIC = 'public';

    public const VISIBILITY_FRIENDS = 'friends';

    public const VISIBILITY_PRIVATE = 'private';

    protected $table = 'posts';

    protected $fillable = [
        'user_id',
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
        if (! $viewer) {
            return $query->where('visibility', self::VISIBILITY_PUBLIC);
        }

        $viewerId = (int) $viewer->getKey();
        $friendIds = app(FriendServiceInterface::class)->friendIds($viewerId);

        return $query->where(function (Builder $q) use ($viewerId, $friendIds): void {
            $q->where('visibility', self::VISIBILITY_PUBLIC)
                ->orWhere('user_id', $viewerId);

            if ($friendIds !== []) {
                $q->orWhere(function (Builder $friendsQuery) use ($friendIds): void {
                    $friendsQuery->where('visibility', self::VISIBILITY_FRIENDS)
                        ->whereIn('user_id', $friendIds);
                });
            }
        });
    }

    public function url(): string
    {
        $username = $this->user?->username ?? 'user';

        return '/u/'.$username.'/blog/'.$this->getKey().'-'.$this->slug;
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
            self::VISIBILITY_PRIVATE => trans('y360.blog.visibility_private'),
            default => trans('y360.blog.visibility_public'),
        };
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
            'visibility' => (string) $this->visibility,
            'visibility_label' => $this->visibilityLabel(),
            'mood' => $this->moodLabel(),
            'view_count' => (int) $this->view_count,
            'allow_comments' => (bool) $this->allow_comments,
            'is_highlighted' => (bool) $this->is_highlighted,
            'published_label' => ($this->published_at ?? $this->created_at)?->format('d/m/Y H:i') ?? '',
            'url' => $this->url(),
            'edit_url' => '/blog/'.$this->getKey().'/sua',
            'author_name' => $author?->effectiveDisplayName() ?? '',
            'author_username' => (string) ($author?->username ?? ''),
            'author_url' => $author ? '/u/'.$author->username : '/',
            'tags' => $this->relationLoaded('tags')
                ? $this->tags->map(fn (Tag $tag) => ['name' => (string) $tag->name, 'slug' => (string) $tag->slug])->values()->all()
                : [],
        ];
    }
}
