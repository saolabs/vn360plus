<?php

namespace App\Modules\Profile;

use App\Modules\Profile\Http\Controllers\Web\ProfileController;
use App\Modules\Profile\Services\ProfileService;
use App\Modules\Profile\Services\ProfileServiceInterface;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProfileServiceInterface::class, ProfileService::class);
    }

    public function routes(): void
    {
        System::context('web')->module(['slug' => 'profile', 'prefix' => '/', 'priority' => 3])
            ->controller(ProfileController::class)
            ->as('profile')
            ->group(function ($module) {
                $module->get('/cai-dat', 'settings')->middleware('session.auth')->name('settings')->viewModule('settings');
                $module->put('/cai-dat', 'updateSettings')->middleware('session.auth')->name('settings.update');
                $module->get('/cai-dat-blog', 'blogSettings')->middleware('session.auth')->name('blog-settings')->viewModule('blog-settings');
                $module->put('/cai-dat-blog', 'updateBlogSettings')->middleware('session.auth')->name('blog-settings.update');
            });

        // Blog nằm ngay gốc (/ten-blog): priority lớn để đăng ký sau mọi trang hệ thống, cả ở router phía client.
        System::context('web')->module(['slug' => 'profile', 'prefix' => '/', 'priority' => 999])
            ->controller(ProfileController::class)
            ->as('profile')
            ->group(function ($module): void {
                $module->get('/{username}', 'show')->name('show')->viewModule('show');
            });
    }
}
