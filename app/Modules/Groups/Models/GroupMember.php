<?php

namespace App\Modules\Groups\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class GroupMember extends Model
{
    protected $table = 'group_members';

    protected $fillable = ['group_id', 'user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
