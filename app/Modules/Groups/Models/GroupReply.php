<?php

namespace App\Modules\Groups\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class GroupReply extends Model
{
    protected $table = 'group_replies';

    protected $fillable = ['topic_id', 'user_id', 'content'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(GroupTopic::class, 'topic_id');
    }
}
