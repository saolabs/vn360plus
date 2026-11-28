<?php

namespace App\Modules\BlogPortal\Models;

use App\Modules\Blog\Models\Post;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Saola\Core\Models\Model;

class Folder extends Model
{
    protected $table = 'folders';

    protected $fillable = [
        'blog_id',
        'name',
        'slug',
        'description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'folder_id');
    }
}
