<?php

namespace App\Modules\Profile\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\BlogPortal\Services\BlogPortalService;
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
    ) {
        parent::__construct();
    }

    public function show(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        return $this->responseModule(
            $this->portal->portalHomeData($blog, $request->user(), $request),
            'show'
        );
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
        $this->portal->syncFromLegacyBlogSettings($updated, [
            'show_blast' => true,
            'show_about' => true,
            'show_friends' => true,
            'show_visitors' => true,
            'show_lists' => true,
            'show_tags' => true,
        ]);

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
