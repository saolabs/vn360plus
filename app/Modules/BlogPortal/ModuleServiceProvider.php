<?php

namespace App\Modules\BlogPortal;

use App\Modules\BlogPortal\Http\Controllers\Web\BlogPortalController;
use App\Modules\BlogPortal\Services\AudioProviderService;
use App\Modules\BlogPortal\Services\BlockDocumentService;
use App\Modules\BlogPortal\Services\BlogExportService;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\BlogPortal\Services\CssAstSanitizer;
use App\Modules\BlogPortal\Services\LayoutSchemaService;
use App\Modules\BlogPortal\Services\MediaAssetService;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CssAstSanitizer::class);
        $this->app->singleton(LayoutSchemaService::class);
        $this->app->singleton(MediaAssetService::class);
        $this->app->singleton(AudioProviderService::class);
        $this->app->singleton(BlockDocumentService::class);
        $this->app->singleton(BlogExportService::class);
        $this->app->singleton(BlogPortalService::class);
    }

    public function routes(): void
    {
        System::context('web')->module(['slug' => 'blog-portal', 'prefix' => '/', 'priority' => 3])
            ->controller(BlogPortalController::class)
            ->as('portal')
            ->group(function ($module): void {
                $module->get('/u/{username}/theme.css', 'themeCss')->name('theme-css');
                $module->get('/u/{username}/guestbook', 'guestbook')->name('guestbook')->viewModule('guestbook');
                $module->get('/u/{username}/profile', 'profileView')->name('profile-view')->viewModule('profile');
                $module->post('/u/{username}/bao-cao', 'reportBlog')->middleware('throttle:10,1')->name('report');

                $module->post('/u/{username}/guestbook', 'storeGuestbook')->middleware(['session.auth', 'throttle:10,1'])->name('guestbook.store');
                $module->delete('/guestbook/{id}', 'deleteGuestbook')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('guestbook.destroy');

                $module->post('/u/{username}/yeu-thich', 'addFavorite')->middleware('session.auth')->name('favorite.add');
                $module->delete('/u/{username}/yeu-thich', 'removeFavorite')->middleware('session.auth')->name('favorite.remove');

                $module->put('/cai-dat-blog/layout', 'saveLayout')->middleware('session.auth')->name('layout.save');
                $module->post('/cai-dat-blog/layout/undo', 'undoLayout')->middleware('session.auth')->name('layout.undo');
                $module->put('/cai-dat-blog/theme', 'saveTheme')->middleware('session.auth')->name('theme.save');

                $module->post('/cai-dat-blog/modules', 'storeCustomModule')->middleware('session.auth')->name('modules.store');
                $module->put('/cai-dat-blog/modules/{moduleKey}', 'updateModule')->middleware('session.auth')->name('modules.update');
                $module->delete('/cai-dat-blog/modules/{moduleKey}', 'deleteCustomModule')->middleware('session.auth')->name('modules.destroy');

                $module->post('/cai-dat-blog/folders', 'storeFolder')->middleware('session.auth')->name('folders.store');
                $module->delete('/cai-dat-blog/folders/{id}', 'deleteFolder')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('folders.destroy');

                $module->put('/cai-dat-blog/audio', 'saveAudio')->middleware('session.auth')->name('audio.save');
                $module->post('/cai-dat-blog/media', 'uploadMedia')->middleware(['session.auth', 'throttle:30,1'])->name('media.upload');
                $module->get('/cai-dat-blog/export', 'exportZip')->middleware('session.auth')->name('export');
            });
    }
}
