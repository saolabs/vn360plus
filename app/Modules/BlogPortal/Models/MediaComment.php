<?php

namespace App\Modules\BlogPortal\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class MediaComment extends Model
{
    protected $table = 'media_comments';

    protected $fillable = ['media_asset_id', 'user_id', 'content'];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'media_asset_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
