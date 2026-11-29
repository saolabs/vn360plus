<?php

namespace App\Modules\Groups\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class GroupTopic extends Model
{
    protected $table = 'group_topics';

    protected $fillable = ['group_id', 'user_id', 'title', 'body', 'last_activity_at'];

    protected function casts(): array
    {
        return ['last_activity_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(GroupReply::class, 'topic_id');
    }
}
