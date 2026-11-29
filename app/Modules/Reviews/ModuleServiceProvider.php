<?php

namespace App\Modules\Reviews;

use App\Modules\Reviews\Http\Controllers\Web\ReviewController;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function routes(): void
    {
        System::context('web')->module(['slug' => 'reviews', 'prefix' => '/', 'priority' => 2])
            ->controller(ReviewController::class)
            ->as('reviews')
            ->group(function ($module) {
                $module->get('/danh-gia', 'index')->name('index')->viewModule('index');
                $module->post('/danh-gia', 'store')->middleware(['session.auth', 'throttle:10,1'])->name('store');
                $module->delete('/danh-gia/{id}', 'destroy')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('destroy');
            });
    }
}
