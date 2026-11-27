<?php

namespace App\Modules\Lists\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class UserList extends Model
{
    protected $table = 'user_lists';

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'items',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
