<?php

namespace App\Modules\Groups\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class Group extends Model
{
    protected $table = 'interest_groups';

    protected $fillable = ['owner_id', 'slug', 'name', 'description'];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(GroupMember::class, 'group_id');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(GroupTopic::class, 'group_id');
    }
}
