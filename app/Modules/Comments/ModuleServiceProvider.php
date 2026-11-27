<?php

namespace App\Modules\Comments;

use App\Modules\Comments\Http\Controllers\Web\CommentController;
use App\Modules\Comments\Models\Comment;
use App\Modules\Comments\Policies\CommentPolicy;
use App\Modules\Comments\Repositories\CommentRepository;
use App\Modules\Comments\Repositories\CommentRepositoryInterface;
use App\Modules\Comments\Services\CommentService;
use App\Modules\Comments\Services\CommentServiceInterface;
use Illuminate\Support\Facades\Gate;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CommentRepositoryInterface::class, CommentRepository::class);
        $this->app->bind(CommentServiceInterface::class, CommentService::class);
    }

    public function routes(): void
    {
        Gate::policy(Comment::class, CommentPolicy::class);

        System::context('web')->module(['slug' => 'comments', 'prefix' => '/', 'priority' => 2])
            ->controller(CommentController::class)
            ->middleware('session.auth')
            ->as('comments')
            ->group(function ($module) {
                $module->post('/blog/{id}/binh-luan', 'store')->middleware('throttle:10,1')->where(['id' => '[0-9]+'])->name('store');
                $module->delete('/binh-luan/{id}', 'destroy')->where(['id' => '[0-9]+'])->name('destroy');
            });
    }
}
