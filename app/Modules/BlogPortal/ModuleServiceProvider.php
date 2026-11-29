<?php

namespace App\Modules\BlogPortal;

use App\Modules\BlogPortal\Http\Controllers\Web\BlogPortalController;
use App\Modules\BlogPortal\Http\Controllers\Web\TestimonialController;
use App\Modules\BlogPortal\Services\AudioProviderService;
use App\Modules\BlogPortal\Services\BlockDocumentService;
use App\Modules\BlogPortal\Services\BlogExportService;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\BlogPortal\Services\CssAstSanitizer;
use App\Modules\BlogPortal\Services\LayoutSchemaService;
use App\Modules\BlogPortal\Services\MediaAssetService;
use App\Modules\BlogPortal\Http\Controllers\Admin\ReportController;
use App\Modules\BlogPortal\Services\BlogReportService;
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
        System::context('admin')->module('reports')->controller(ReportController::class)
            ->menu(['title' => 'admin.reports.title', 'ability' => 'admin.reports.view', 'icon' => 'flag', 'order' => 50])
            ->list([
                'service' => BlogReportService::class,
                'columns' => [
                    'blog_id' => ['label' => 'admin.reports.blog', 'value' => [BlogReportService::class, 'adminBlog']],
                    'reporter_id' => ['label' => 'admin.reports.reporter', 'value' => [BlogReportService::class, 'adminReporter']],
                    'reason' => ['label' => 'admin.reports.reason'],
                    'details' => ['label' => 'admin.reports.details'],
                    'status' => ['label' => 'admin.reports.status', 'type' => 'badge', 'value' => [BlogReportService::class, 'adminStatus']],
                ],
                'search' => ['reason', 'details', 'status'],
                'sort' => ['status'],
            ])
            ->form([
                'service' => BlogReportService::class,
                'fields' => [
                    'status' => ['type' => 'select', 'label' => 'admin.reports.status', 'rules' => ['required'], 'options' => [BlogReportService::class, 'statusOptions']],
                ],
            ])
            ->routes(fn ($module) => ReportController::routes($module));

        System::context('web')->module(['slug' => 'blog-portal', 'prefix' => '/', 'priority' => 3])
            ->controller(BlogPortalController::class)
            ->as('portal')
            ->group(function ($module): void {
                $module->get('/kho-giao-dien', 'themeGallery')->name('gallery')->viewModule('gallery');
                $module->post('/kho-giao-dien/xem-thu', 'previewDraft')->middleware(['session.auth', 'throttle:30,1'])->name('gallery.preview');
                $module->get('/huong-dan-css', 'cssGuide')->name('css-guide')->viewModule('css-guide');
                $module->get('/huong-dan-css/tai-ve', 'cssGuideDownload')->name('css-guide.download');
                $module->get('/cai-dat-blog/quan-ly-album', 'manageAlbums')->middleware('session.auth')->name('album.manage')->viewModule('album-manage');
                $module->post('/cai-dat-blog/quan-ly-album', 'createAlbum')->middleware(['session.auth', 'throttle:30,1'])->name('album.create');
                $module->put('/cai-dat-blog/quan-ly-album', 'updateAlbum')->middleware('session.auth')->name('album.update');
                $module->delete('/cai-dat-blog/quan-ly-album', 'deleteAlbum')->middleware('session.auth')->name('album.delete');
                $module->post('/cai-dat-blog/album', 'storePhotos')->middleware(['session.auth', 'throttle:20,1'])->name('album.store');
                $module->delete('/cai-dat-blog/album/{id}', 'deletePhoto')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('album.destroy');

                $module->delete('/guestbook/{id}', 'deleteGuestbook')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('guestbook.destroy');


                $module->put('/cai-dat-blog/layout', 'saveLayout')->middleware('session.auth')->name('layout.save');
                $module->post('/cai-dat-blog/layout/undo', 'undoLayout')->middleware('session.auth')->name('layout.undo');
                $module->put('/cai-dat-blog/theme', 'saveTheme')->middleware('session.auth')->name('theme.save');

                $module->post('/cai-dat-blog/modules', 'storeCustomModule')->middleware('session.auth')->name('modules.store');
                $module->put('/cai-dat-blog/modules/{moduleKey}', 'updateModule')->middleware('session.auth')->name('modules.update');
                $module->delete('/cai-dat-blog/modules/{moduleKey}', 'deleteCustomModule')->middleware('session.auth')->name('modules.destroy');

                $module->post('/cai-dat-blog/folders', 'storeFolder')->middleware('session.auth')->name('folders.store');
                $module->delete('/cai-dat-blog/folders/{id}', 'deleteFolder')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('folders.destroy');

                $module->put('/cai-dat-blog/audio', 'saveAudio')->middleware('session.auth')->name('audio.save');
                $module->put('/cai-dat-blog/album-quyen', 'albumVisibility')->middleware('session.auth')->name('album.visibility');
                $module->delete('/anh-binh-luan/{id}', 'deletePhotoComment')->middleware('session.auth')->where(['id' => '[0-9]+'])->name('photo.comment.destroy');
                $module->put('/loi-gioi-thieu/{id}', [TestimonialController::class, 'approve'])->middleware('session.auth')->where(['id' => '[0-9]+'])->name('testimonial.approve');
                $module->delete('/loi-gioi-thieu/{id}', [TestimonialController::class, 'destroy'])->middleware('session.auth')->where(['id' => '[0-9]+'])->name('testimonial.destroy');
                $module->post('/cai-dat-blog/media', 'uploadMedia')->middleware(['session.auth', 'throttle:30,1'])->name('media.upload');
                $module->get('/cai-dat-blog/export', 'exportZip')->middleware('session.auth')->name('export');
            });

        // Blog nằm ngay gốc (/ten-blog): priority lớn để đăng ký sau mọi trang hệ thống, cả ở router phía client.
        System::context('web')->module(['slug' => 'blog-portal', 'prefix' => '/', 'priority' => 998])
            ->controller(BlogPortalController::class)
            ->as('portal')
            ->group(function ($module): void {
                $module->get('/{username}/theme.css', 'themeCss')->name('theme-css');
                $module->get('/{username}/guestbook', 'guestbook')->name('guestbook')->viewModule('guestbook');
                $module->get('/{username}/profile', 'profileView')->name('profile-view')->viewModule('profile');
                $module->get('/{username}/album', 'album')->name('album')->viewModule('album');
                $module->get('/{username}/album/{id}', 'photo')->where(['id' => '[0-9]+'])->name('photo')->viewModule('photo');
                $module->post('/{username}/album/{id}/binh-luan', 'storePhotoComment')->middleware(['session.auth', 'throttle:10,1'])->where(['id' => '[0-9]+'])->name('photo.comment.store');
                $module->post('/{username}/loi-gioi-thieu', [TestimonialController::class, 'store'])->middleware(['session.auth', 'throttle:10,1'])->name('testimonial.store');
                $module->post('/{username}/bao-cao', 'reportBlog')->middleware('throttle:10,1')->name('report');
                $module->post('/{username}/guestbook', 'storeGuestbook')->middleware(['session.auth', 'throttle:10,1'])->name('guestbook.store');
                $module->post('/{username}/yeu-thich', 'addFavorite')->middleware('session.auth')->name('favorite.add');
                $module->delete('/{username}/yeu-thich', 'removeFavorite')->middleware('session.auth')->name('favorite.remove');
            });
    }
}
