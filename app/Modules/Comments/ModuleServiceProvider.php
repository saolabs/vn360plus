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
use App\Modules\Comments\Http\Controllers\Admin\CommentController as AdminCommentController;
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
        System::context('admin')->module('comments')->controller(AdminCommentController::class)
            ->menu(['title' => 'admin.comments.title', 'ability' => 'admin.comments.view', 'icon' => 'message-circle', 'order' => 40])
            ->list([
                'service' => CommentService::class,
                'query' => [CommentService::class, 'adminQuery'],
                'columns' => [
                    'content' => ['label' => 'admin.comments.content'],
                    'user_id' => ['label' => 'admin.comments.author', 'value' => [CommentService::class, 'adminAuthor']],
                    'post_id' => ['label' => 'admin.comments.post', 'value' => [CommentService::class, 'adminPost']],
                    'created_at' => ['label' => 'admin.comments.created', 'type' => 'date'],
                ],
                'search' => ['content'],
                'sort' => ['created_at'],
            ])
            ->routes(fn ($module) => AdminCommentController::routes($module));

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
