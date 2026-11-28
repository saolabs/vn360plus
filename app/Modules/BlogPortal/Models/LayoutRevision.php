<?php

namespace App\Modules\BlogPortal\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class LayoutRevision extends Model
{
    protected $table = 'layout_revisions';

    public $timestamps = false;

    protected $fillable = [
        'blog_id',
        'layout_preset',
        'layout_schema',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'layout_schema' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }
}
