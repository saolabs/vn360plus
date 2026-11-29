<?php

namespace App\Modules\Comments\Models;

use App\Modules\Blog\Models\Post;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Saola\Core\Models\Model;

class Comment extends Model
{
    use SoftDeletes;

    protected $table = 'comments';

    protected $deleteMode = 'soft';

    protected static function booted(): void
    {
        $invalidate = fn (self $comment) => app(BlogPortalService::class)
            ->invalidateUserBlog((int) Post::withTrashed()->whereKey($comment->post_id)->value('user_id'));
        static::deleted($invalidate);
        static::restored($invalidate);
    }

    protected $fillable = [
        'post_id',
        'user_id',
        'parent_id',
        'content',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
