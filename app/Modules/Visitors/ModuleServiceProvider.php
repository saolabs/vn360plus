<?php

namespace App\Modules\Visitors;

use App\Modules\Visitors\Repositories\VisitorRepository;
use App\Modules\Visitors\Repositories\VisitorRepositoryInterface;
use App\Modules\Visitors\Services\VisitorService;
use App\Modules\Visitors\Services\VisitorServiceInterface;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VisitorRepositoryInterface::class, VisitorRepository::class);
        $this->app->bind(VisitorServiceInterface::class, VisitorService::class);
    }

    public function routes(): void
    {
    }
}
