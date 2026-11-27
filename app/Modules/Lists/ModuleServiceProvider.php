<?php

namespace App\Modules\Lists;

use App\Modules\Lists\Repositories\UserListRepository;
use App\Modules\Lists\Repositories\UserListRepositoryInterface;
use App\Modules\Lists\Services\UserListService;
use App\Modules\Lists\Services\UserListServiceInterface;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserListRepositoryInterface::class, UserListRepository::class);
        $this->app->bind(UserListServiceInterface::class, UserListService::class);
    }

    public function routes(): void
    {
    }
}
