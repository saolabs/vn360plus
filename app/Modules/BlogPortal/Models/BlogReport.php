<?php

namespace App\Modules\BlogPortal\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class BlogReport extends Model
{
    protected $table = 'blog_reports';

    protected $fillable = [
        'blog_id',
        'reporter_id',
        'reason',
        'details',
        'status',
    ];

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }
}
