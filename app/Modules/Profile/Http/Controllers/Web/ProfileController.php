<?php

namespace App\Modules\Profile\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\BlogPortal\Services\ThemeGalleryService;
use App\Modules\Profile\Http\Requests\UpdateBlogSettingsRequest;
use App\Modules\Profile\Http\Requests\UpdateSettingsRequest;
use App\Modules\Profile\Services\ProfileServiceInterface;
use Illuminate\Http\Request;

class ProfileController extends WebController
{
    protected $module = 'profile';

    public function __construct(
        private ProfileServiceInterface $profileService,
        private BlogPortalService $portal,
        private ThemeGalleryService $gallery,
    ) {
        parent::__construct();
    }

    public function show(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        $data = $this->portal->portalHomeData($blog, $request->user(), $request);
        if ($preview = $this->gallery->previewing($request)) {
            $data['pageTheme'] = 'classic';
            $data['blog']['css_url'] = '/'.$blog->slug.'/theme.css?'.ThemeGalleryService::query($preview['slug']).'&t='.crc32($preview['css']);
            $data['preview'] = [
                'name' => $preview['name'],
                'css' => $preview['css'],
                'warnings' => array_slice($this->gallery->compile($preview, $blog)['warnings'], 0, 8),
            ];
        }

        return $this->responseModule($data, 'show');
    }

    public function settings(Request $request)
    {
        return $this->responseModule(
            $this->profileService->settingsPageData($request->user()),
            'settings'
        );
    }

    public function updateSettings(UpdateSettingsRequest $request)
    {
        $updated = $this->profileService->updateSettings(
            $request->user(),
            $request->validated(),
            $request->file('avatar'),
            $request->file('header_image')
        );
        $this->portal->syncFromLegacyBlogSettings($updated, []);

        return redirect('/cai-dat')->with('status', trans('y360.profile.settings_saved'));
    }

    public function blogSettings(Request $request)
    {
        return $this->responseModule(
            $this->portal->blogStudioData($request->user()),
            'blog-settings'
        );
    }

    public function updateBlogSettings(UpdateBlogSettingsRequest $request)
    {
        $validated = $request->validated();
        $updatedUser = $this->profileService->updateBlogSettings(
            $request->user(),
            $validated,
            $request->file('header_image')
        );
        $this->portal->syncFromLegacyBlogSettings($updatedUser, $validated);

        return redirect('/cai-dat-blog')->with('status', trans('y360.blog_settings.saved'));
    }
}
