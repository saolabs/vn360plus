<?php

namespace App\Modules\Auth;

use App\Modules\Auth\Http\Controllers\Web\AuthController;
use App\Modules\Auth\Services\AuthService;
use App\Modules\Auth\Services\AuthServiceInterface;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
    }

    public function routes(): void
    {
        System::context('web')->module(['slug' => 'auth', 'prefix' => '/', 'priority' => 2])
            ->controller(AuthController::class)
            ->as('auth')
            ->group(function ($module) {
                $module->get('/dang-ky', 'showRegister')->name('register')->viewModule('register');
                $module->post('/dang-ky', 'register')->name('register.store');
                $module->get('/dang-nhap', 'showLogin')->name('login')->viewModule('login');
                $module->post('/dang-nhap', 'login')->middleware('throttle:20,1')->name('login.store');
                $module->get('/quen-mat-khau', 'showForgot')->name('forgot')->viewModule('forgot');
                $module->post('/quen-mat-khau', 'sendResetLink')->middleware('throttle:5,1')->name('forgot.send');
                $module->get('/dat-lai-mat-khau', 'showReset')->name('reset')->viewModule('reset');
                $module->post('/dat-lai-mat-khau', 'resetPassword')->middleware('throttle:10,1')->name('reset.store');
                $module->put('/cai-dat/mat-khau', 'changePassword')->middleware(['session.auth', 'throttle:10,1'])->name('password.update');
                $module->post('/dang-xuat', 'logout')->middleware('session.auth')->name('logout');
            });
    }
}
