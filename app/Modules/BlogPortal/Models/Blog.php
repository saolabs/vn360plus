<?php

namespace App\Modules\BlogPortal\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Saola\Core\Models\Model;

class Blog extends Model
{
    protected $table = 'blogs';

    protected $fillable = [
        'user_id',
        'slug',
        'title',
        'subtitle',
        'profile_meta',
        'layout_preset',
        'layout_schema',
        'active_theme_id',
        'audio_config',
        'pageview_count',
    ];

    protected function casts(): array
    {
        return [
            'profile_meta' => 'array',
            'layout_schema' => 'array',
            'audio_config' => 'array',
            'pageview_count' => 'integer',
            'active_theme_id' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(BlogModule::class, 'blog_id');
    }

    public function themes(): HasMany
    {
        return $this->hasMany(BlogTheme::class, 'blog_id');
    }

    public function activeTheme(): BelongsTo
    {
        return $this->belongsTo(BlogTheme::class, 'active_theme_id');
    }

    public function folders(): HasMany
    {
        return $this->hasMany(Folder::class, 'blog_id')->orderBy('sort_order')->orderBy('id');
    }

    public function guestbookEntries(): HasMany
    {
        return $this->hasMany(GuestbookEntry::class, 'blog_id')->latest('id');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(FavoriteBlog::class, 'blog_id')->latest('id');
    }

    public function favoritedBy(): HasMany
    {
        return $this->hasMany(FavoriteBlog::class, 'target_blog_id');
    }

    public function layoutRevisions(): HasMany
    {
        return $this->hasMany(LayoutRevision::class, 'blog_id')->latest('id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(BlogReport::class, 'blog_id')->latest('id');
    }
}
