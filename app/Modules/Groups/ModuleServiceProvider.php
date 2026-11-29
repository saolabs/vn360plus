<?php

namespace App\Modules\Groups;

use App\Modules\Groups\Http\Controllers\Web\GroupController;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function routes(): void
    {
        System::context('web')->module(['slug' => 'groups', 'prefix' => '/', 'priority' => 2])
            ->controller(GroupController::class)
            ->as('groups')
            ->group(function ($module) {
                $number = ['id' => '[0-9]+'];
                $slug = ['slug' => '[a-z0-9\-]+'];
                $module->get('/nhom', 'index')->name('index')->viewModule('index');
                $module->get('/nhom/{slug}', 'show')->where($slug)->name('show')->viewModule('show');
                $module->get('/nhom/{slug}/chu-de/{id}', 'topic')->where($slug + $number)->name('topic')->viewModule('topic');
                $module->post('/nhom', 'store')->middleware(['session.auth', 'throttle:5,1'])->name('store');
                $module->post('/nhom/{slug}/tham-gia', 'join')->middleware('session.auth')->where($slug)->name('join');
                $module->delete('/nhom/{slug}/tham-gia', 'leave')->middleware('session.auth')->where($slug)->name('leave');
                $module->delete('/nhom/{slug}', 'destroy')->middleware('session.auth')->where($slug)->name('destroy');
                $module->post('/nhom/{slug}/chu-de', 'storeTopic')->middleware(['session.auth', 'throttle:10,1'])->where($slug)->name('topic.store');
                $module->post('/nhom/{slug}/chu-de/{id}/tra-loi', 'reply')->middleware(['session.auth', 'throttle:10,1'])->where($slug + $number)->name('reply');
                $module->delete('/nhom-chu-de/{id}', 'destroyTopic')->middleware('session.auth')->where($number)->name('topic.destroy');
                $module->delete('/nhom-tra-loi/{id}', 'destroyReply')->middleware('session.auth')->where($number)->name('reply.destroy');
            });
    }
}
