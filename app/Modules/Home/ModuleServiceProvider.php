<?php

namespace App\Modules\Home;

use App\Modules\Home\Http\Controllers\Web\HomeController;
use App\Modules\Home\Services\HomeService;
use App\Modules\Home\Services\HomeServiceInterface;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HomeServiceInterface::class, HomeService::class);
    }

    public function routes(): void
    {
        System::context('web')->module(['slug' => 'home', 'prefix' => '/', 'priority' => 1])
            ->controller(HomeController::class)
            ->as('home')
            ->group(function ($module) {
                $module->get('/', 'index')->name('index')->viewModule('landing');
            });
    }
}
