<?php

namespace App\Modules\Home\Repositories;

use App\Modules\Home\Models\CommunityPick;
use Saola\Core\Database\Repositories\BaseRepository;

class CommunityPickRepository extends BaseRepository
{
    protected $model = CommunityPick::class;
}
