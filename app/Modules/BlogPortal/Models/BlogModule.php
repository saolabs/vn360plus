<?php

namespace App\Modules\BlogPortal\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class BlogModule extends Model
{
    protected $table = 'blog_modules';

    protected $fillable = [
        'blog_id',
        'module_key',
        'module_type',
        'title',
        'hide_title',
        'config',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'hide_title' => 'boolean',
            'config' => 'array',
            'is_visible' => 'boolean',
        ];
    }

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }
}
