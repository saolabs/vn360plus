<?php

namespace App\Modules\User;

use App\Modules\User\Http\Controllers\Admin\UserController as AdminUserController;
use App\Modules\User\Http\Controllers\Api\UserController as ApiUserController;
use App\Modules\User\Http\Controllers\Web\UserController;
use App\Modules\User\Models\User;
use App\Modules\User\Policies\UserPolicy;
use App\Modules\User\Repositories\UserRepository;
use App\Modules\User\Repositories\UserRepositoryInterface;
use App\Modules\User\Services\UserService;
use App\Modules\User\Services\UserServiceInterface;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
    }

    public function routes(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Route::model('user', User::class);

        System::context('web')->module(['slug' => 'users', 'prefix' => 'users', 'priority' => 1])
            ->controller(UserController::class)
            ->middleware('session.auth')
            ->as('users')
            ->title('Users')
            ->description('User profile management')
            ->displayName('Users')
            ->group(function ($module) {
                $module->get('/profile', 'profile')->name('profile')->viewModule('profile');
                $module->put('/profile', 'updateProfile')->name('update-profile');
                $module->put('/password', 'updatePassword')->name('update-password');
            });

        System::context('admin')->module('users')->controller(AdminUserController::class)
            ->menu(['title' => 'admin.users.title', 'ability' => 'users.viewAny', 'icon' => 'users', 'order' => 20])
            ->list([
                'service' => UserService::class,
                'query' => [UserService::class, 'adminQuery'],
                'columns' => ['name' => ['label' => 'admin.users.name'], 'email' => ['label' => 'admin.users.email']],
                'search' => ['name', 'email'],
                'sort' => ['name', 'email'],
            ])
            ->form([
                'service' => UserService::class,
                'save' => [UserService::class, 'saveFromAdmin'],
                'fields' => [
                    'name' => ['type' => 'text', 'label' => 'admin.users.name', 'rules' => ['required', 'string', 'max:255']],
                    'email' => ['type' => 'email', 'label' => 'admin.users.email', 'rules' => ['required', 'email', 'max:255', 'unique:users,email,{id}']],
                    'password' => ['type' => 'password', 'label' => 'admin.resource.password', 'writeOnly' => true, 'optionalOnUpdate' => true,
                        'rules' => ['required', 'string', 'min:12', 'max:255', 'confirmed']],
                    'password_confirmation' => ['type' => 'password', 'label' => 'admin.resource.password_confirmation', 'writeOnly' => true,
                        'persist' => false, 'optionalOnUpdate' => true, 'rules' => ['required', 'string', 'max:255']],
                ],
            ])
            ->routes(fn ($module) => AdminUserController::routes($module));

        System::context('api')->module(['slug' => 'users', 'prefix' => 'users', 'priority' => 1])
            ->controller(ApiUserController::class)
            ->middleware(['web', 'session.auth'])
            ->as('users')
            ->title('Users API')
            ->description('User management API')
            ->displayName('Users')
            ->group(function ($module) {
                $module->get('/', 'index')->name('index');
                $module->post('/', 'store')->name('store');
                $module->get('/{user}', 'show')->name('show');
                $module->put('/{user}', 'update')->name('update');
                $module->delete('/{user}', 'destroy')->name('destroy');
            });
    }
}
