<?php

namespace App\Modules\Blast;

use App\Modules\Blast\Http\Controllers\Web\BlastController;
use App\Modules\Blast\Repositories\BlastRepository;
use App\Modules\Blast\Repositories\BlastRepositoryInterface;
use App\Modules\Blast\Services\BlastService;
use App\Modules\Blast\Services\BlastServiceInterface;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BlastRepositoryInterface::class, BlastRepository::class);
        $this->app->bind(BlastServiceInterface::class, BlastService::class);
    }

    public function routes(): void
    {
        System::context('web')->module(['slug' => 'blast', 'prefix' => '/', 'priority' => 2])
            ->controller(BlastController::class)
            ->middleware('session.auth')
            ->as('blast')
            ->group(function ($module) {
                $module->post('/blast', 'store')->name('store');
                $module->post('/blast/{id}/tra-loi', 'reply')->middleware('throttle:10,1')->where(['id' => '[0-9]+'])->name('reply');
                $module->delete('/blast-tra-loi/{id}', 'destroyReply')->where(['id' => '[0-9]+'])->name('reply.destroy');
            });

        System::context('web')->module(['slug' => 'blast', 'prefix' => '/', 'priority' => 2])
            ->controller(BlastController::class)
            ->as('blast')
            ->group(function ($module) {
                $module->get('/blast/{id}', 'show')->where(['id' => '[0-9]+'])->name('show')->viewModule('show');
            });
    }
}
