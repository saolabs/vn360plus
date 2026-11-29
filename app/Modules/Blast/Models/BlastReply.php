<?php

namespace App\Modules\Blast\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class BlastReply extends Model
{
    protected $table = 'blast_replies';

    protected $fillable = ['blast_id', 'user_id', 'content'];

    public function blast(): BelongsTo
    {
        return $this->belongsTo(Blast::class, 'blast_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
