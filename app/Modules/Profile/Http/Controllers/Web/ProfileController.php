<?php

namespace App\Modules\Profile\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Profile\Http\Requests\UpdateBlogSettingsRequest;
use App\Modules\Profile\Http\Requests\UpdateSettingsRequest;
use App\Modules\Profile\Services\ProfileServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;

class ProfileController extends WebController
{
    protected $module = 'profile';

    public function __construct(private ProfileServiceInterface $profileService)
    {
        parent::__construct();
    }

    public function show(Request $request, string $username)
    {
        $owner = User::query()->where('username', strtolower($username))->firstOrFail();

        return $this->responseModule(
            $this->profileService->profilePageData($owner, $request->user()),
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
        $this->profileService->updateSettings(
            $request->user(),
            $request->validated(),
            $request->file('avatar'),
            $request->file('header_image')
        );

        return redirect('/cai-dat')->with('status', trans('y360.profile.settings_saved'));
    }

    public function blogSettings(Request $request)
    {
        return $this->responseModule(
            $this->profileService->blogSettingsPageData($request->user()),
            'blog-settings'
        );
    }

    public function updateBlogSettings(UpdateBlogSettingsRequest $request)
    {
        $this->profileService->updateBlogSettings(
            $request->user(),
            $request->validated(),
            $request->file('header_image')
        );

        return redirect('/cai-dat-blog')->with('status', trans('y360.blog_settings.saved'));
    }
}
