<?php

namespace App\Modules\Blog\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Saola\Core\Models\Model;

class Tag extends Model
{
    protected $table = 'tags';

    protected $fillable = [
        'name',
        'slug',
    ];

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_tag', 'tag_id', 'post_id');
    }
}
