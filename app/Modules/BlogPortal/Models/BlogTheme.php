<?php

namespace App\Modules\BlogPortal\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class BlogTheme extends Model
{
    protected $table = 'blog_themes';

    protected $fillable = [
        'blog_id',
        'base_preset_id',
        'design_tokens',
        'raw_custom_css',
        'sanitized_css',
        'css_hash',
    ];

    protected function casts(): array
    {
        return [
            'design_tokens' => 'array',
        ];
    }

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }
}
