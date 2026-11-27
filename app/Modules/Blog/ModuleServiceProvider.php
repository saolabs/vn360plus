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
        Gate::policy(Post::class, PostPolicy::class);

        System::context('web')->module(['slug' => 'blog', 'prefix' => '/', 'priority' => 2])
            ->controller(BlogController::class)
            ->as('blog')
            ->group(function ($module) {
                $module->get('/u/{username}/blog', 'index')->name('index')->viewModule('index');
                $module->get('/u/{username}/blog/{postParam}', 'show')->name('show')->viewModule('show');
                $module->get('/u/{username}/rss', 'rss')->name('rss');

                $module->get('/viet-bai', 'create')->middleware('session.auth')->name('create')->viewModule('editor');
                $module->post('/blog', 'store')->middleware('session.auth')->name('store');
                $module->get('/blog/{id}/sua', 'edit')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('edit')->viewModule('editor');
                $module->put('/blog/{id}', 'update')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('update');
                $module->delete('/blog/{id}', 'destroy')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('destroy');
            });
    }
}
