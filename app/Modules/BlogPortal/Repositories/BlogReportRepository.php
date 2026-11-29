<?php

namespace App\Modules\BlogPortal\Repositories;

use App\Modules\BlogPortal\Models\BlogReport;
use Saola\Core\Database\Repositories\BaseRepository;

class BlogReportRepository extends BaseRepository
{
    protected $model = BlogReport::class;
}
