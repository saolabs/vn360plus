<?php

namespace App\Modules\BlogPortal\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class FavoriteBlog extends Model
{
    protected $table = 'favorite_blogs';

    protected $fillable = [
        'blog_id',
        'target_blog_id',
        'note',
    ];

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }

    public function targetBlog(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'target_blog_id');
    }
}
