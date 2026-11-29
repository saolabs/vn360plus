<?php

namespace App\Modules\Friends;

use App\Modules\Friends\Http\Controllers\Web\FriendController;
use App\Modules\Friends\Repositories\FriendshipRepository;
use App\Modules\Friends\Repositories\FriendshipRepositoryInterface;
use App\Modules\Friends\Services\FriendService;
use App\Modules\Friends\Services\FriendServiceInterface;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(FriendshipRepositoryInterface::class, FriendshipRepository::class);
        $this->app->bind(FriendServiceInterface::class, FriendService::class);
    }

    public function routes(): void
    {
        System::context('web')->module(['slug' => 'friends', 'prefix' => '/', 'priority' => 2])
            ->controller(FriendController::class)
            ->middleware('session.auth')
            ->as('friends')
            ->group(function ($module) {
                $module->get('/ban-be', 'index')->name('index')->viewModule('index');
                $module->post('/ban-be/{username}', 'sendRequest')->name('request');
                $module->post('/ban-be/{username}/chan', 'block')->name('block');
                $module->delete('/ban-be/{username}/chan', 'unblock')->name('unblock');
                $module->put('/ban-be/{username}/nhom', 'circle')->name('circle');
                $module->post('/ban-be/{id}/chap-nhan', 'accept')->where(['id' => '[0-9]+'])->name('accept');
                $module->delete('/ban-be/{id}', 'remove')->where(['id' => '[0-9]+'])->name('remove');
            });
    }
}
