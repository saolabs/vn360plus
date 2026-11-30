<?php

namespace App\Modules\Home;

use App\Modules\Home\Http\Controllers\Web\HomeController;
use App\Modules\Home\Services\HomeService;
use App\Modules\Home\Services\HomeServiceInterface;
use App\Modules\Home\Http\Controllers\Admin\CommunityController;
use App\Modules\Home\Services\CommunityPickService;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HomeServiceInterface::class, HomeService::class);
    }

    public function routes(): void
    {
        System::context('admin')->module('community')->controller(CommunityController::class)
            ->menu(['title' => 'admin.community.title', 'ability' => 'admin.community.view', 'icon' => 'star', 'order' => 60])
            ->list([
                'service' => CommunityPickService::class,
                'columns' => [
                    'kind' => ['label' => 'admin.community.kind', 'type' => 'badge', 'value' => [CommunityPickService::class, 'adminKind']],
                    'user_id' => ['label' => 'admin.community.user', 'value' => [CommunityPickService::class, 'adminUser']],
                    'title' => ['label' => 'admin.community.name'],
                    'url' => ['label' => 'admin.community.url'],
                ],
                'search' => ['title'],
                'sort' => ['kind', 'title'],
            ])
            ->form([
                'service' => CommunityPickService::class,
                'prepare' => [CommunityPickService::class, 'prepareAdmin'],
                'fields' => [
                    'kind' => ['type' => 'select', 'label' => 'admin.community.kind', 'default' => 'notice', 'rules' => ['required', 'in:featured,notice'],
                        'options' => ['featured' => 'admin.community.featured', 'notice' => 'admin.community.notice']],
                    'user_id' => ['type' => 'select', 'label' => 'admin.community.user', 'rules' => ['nullable', 'required_if:kind,featured', 'integer', 'exists:users,id'],
                        'options' => [CommunityPickService::class, 'userOptions']],
                    'title' => ['type' => 'text', 'label' => 'admin.community.name', 'rules' => ['nullable', 'required_if:kind,notice', 'string', 'max:160']],
                    'body' => ['type' => 'textarea', 'label' => 'admin.community.body', 'rules' => ['nullable', 'string', 'max:600']],
                    'url' => ['type' => 'text', 'label' => 'admin.community.url', 'rules' => ['nullable', 'string', 'max:500', 'regex:#^(https?://|/(?!/))#i']],
                ],
            ])
            ->routes(fn ($module) => CommunityController::routes($module));

        System::context('web')->module(['slug' => 'home', 'prefix' => '/', 'priority' => 1])
            ->controller(HomeController::class)
            ->as('home')
            ->group(function ($module) {
                $module->get('/', 'index')->name('index')->viewModule('community');
                $module->get('/cong-dong', 'community')->name('community')->viewModule('community');
                $module->get('/tai-ve', 'downloads')->name('downloads')->viewModule('downloads');
                $module->get('/tai-ve/{slug}', 'downloadApp')->name('downloads.app')->viewModule('download-app');
                $module->get('/gioi-thieu', 'about')->name('about')->viewModule('about');
                $module->get('/dieu-khoan', 'terms')->name('terms')->viewModule('terms');
                $module->get('/chinh-sach-bao-mat', 'privacy')->name('privacy')->viewModule('privacy');
                $module->get('/thong-bao', 'notices')->middleware('session.auth')->name('notices')->viewModule('notices');
            });
    }
}
