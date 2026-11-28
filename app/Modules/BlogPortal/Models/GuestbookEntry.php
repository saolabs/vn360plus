<?php

namespace App\Modules\BlogPortal\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class GuestbookEntry extends Model
{
    protected $table = 'guestbook_entries';

    protected $fillable = [
        'blog_id',
        'author_id',
        'content',
        'is_private',
    ];

    protected function casts(): array
    {
        return [
            'is_private' => 'boolean',
        ];
    }

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
