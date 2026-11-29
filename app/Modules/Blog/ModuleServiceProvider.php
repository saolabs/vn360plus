<?php

namespace App\Modules\Blog;

use App\Modules\Blog\Http\Controllers\Web\BlogController;
use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Policies\PostPolicy;
use App\Modules\Blog\Repositories\PostRepository;
use App\Modules\Blog\Repositories\PostRepositoryInterface;
use App\Modules\Blog\Services\PostService;
use App\Modules\Blog\Services\PostServiceInterface;
use Illuminate\Support\Facades\Gate;
use App\Modules\Blog\Http\Controllers\Admin\PostController as AdminPostController;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PostRepositoryInterface::class, PostRepository::class);
        $this->app->bind(PostServiceInterface::class, PostService::class);
    }

    public function routes(): void
    {
        System::context('admin')->module('posts')->controller(AdminPostController::class)
            ->menu(['title' => 'admin.posts.title', 'ability' => 'admin.posts.view', 'icon' => 'file-text', 'order' => 30])
            ->list([
                'service' => PostService::class,
                'query' => [PostService::class, 'adminQuery'],
                'columns' => [
                    'title' => ['label' => 'admin.posts.name'],
                    'user_id' => ['label' => 'admin.posts.author', 'value' => [PostService::class, 'adminAuthor']],
                    'visibility' => ['label' => 'admin.posts.visibility', 'type' => 'badge', 'value' => [PostService::class, 'adminVisibility']],
                    'view_count' => ['label' => 'admin.posts.views', 'type' => 'number', 'decimals' => 0],
                    'published_at' => ['label' => 'admin.posts.published', 'type' => 'date'],
                ],
                'search' => ['title'],
                'sort' => ['published_at', 'title', 'view_count'],
            ])
            ->routes(fn ($module) => AdminPostController::routes($module));

        Gate::policy(Post::class, PostPolicy::class);

        System::context('web')->module(['slug' => 'blog', 'prefix' => '/', 'priority' => 2])
            ->controller(BlogController::class)
            ->as('blog')
            ->group(function ($module) {

                $module->get('/viet-bai', 'create')->middleware('session.auth')->name('create')->viewModule('editor');
                $module->post('/blog', 'store')->middleware('session.auth')->name('store');
                $module->get('/blog/{id}/sua', 'edit')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('edit')->viewModule('editor');
                $module->put('/blog/{id}', 'update')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('update');
                $module->delete('/blog/{id}', 'destroy')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('destroy');
            });

        // Blog nằm ngay gốc (/ten-blog): priority lớn để đăng ký sau mọi trang hệ thống, cả ở router phía client.
        System::context('web')->module(['slug' => 'blog', 'prefix' => '/', 'priority' => 997])
            ->controller(BlogController::class)
            ->as('blog')
            ->group(function ($module): void {
                $module->get('/{username}/blog', 'index')->name('index')->viewModule('index');
                $module->get('/{username}/blog/{postParam}', 'show')->name('show')->viewModule('show');
                $module->get('/{username}/rss', 'rss')->name('rss');
            });
    }
}
