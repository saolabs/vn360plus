<?php

namespace App\Modules\Home\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Saola\Core\Models\Model;

class CommunityPick extends Model
{
    use SoftDeletes;

    protected $deleteMode = 'soft';

    public const FEATURED = 'featured';

    public const NOTICE = 'notice';

    protected $table = 'community_picks';

    protected $fillable = ['kind', 'user_id', 'title', 'body', 'url'];
}
