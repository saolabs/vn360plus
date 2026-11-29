<?php

namespace App\Modules\User\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\User\Http\Requests\UpdatePasswordRequest;
use App\Modules\User\Http\Requests\UpdateProfileRequest;
use App\Modules\User\Http\Resources\UserResource;
use App\Modules\User\Services\UserServiceInterface;
use Illuminate\Http\Request;

class UserController extends WebController
{
    protected $module = 'users';

    public function __construct(private UserServiceInterface $userService)
    {
        parent::__construct();
    }

    public function profile(Request $request)
    {
        return $this->response($this->profileData($request), '@module.profile');
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $this->userService->updateProfile($request->user(), $request->validated());

        return $this->saved($request, 'Profile updated successfully');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $this->userService->update($request->user()->getKey(), ['password' => $request->validated('password')]);
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return $this->saved($request, 'Password updated successfully');
    }

    private function saved(Request $request, string $message)
    {
        $request->session()->flash('status', $message);
        if ($this->wantsJsonResponse($request)) {
            return $this->response([...$this->profileData($request), 'message' => $message], null, ['forceJson' => true]);
        }

        return redirect()->route('web.users.profile')->with('status', $message);
    }

    private function profileData(Request $request): array
    {
        $user = UserResource::make($request->user()->fresh())->resolve($request);
        $user['name'] = old('name', $user['name']);
        $user['email'] = old('email', $user['email']);

        return [
            // Đầu trang dùng chung cần biết ai đang đăng nhập.
            'authUser' => $request->user()->toSummaryArray(),
            'user' => $user,
            'profileUrl' => route('web.users.update-profile', [], false),
            'passwordUrl' => route('web.users.update-password', [], false),
            'csrf' => csrf_token(),
            'notice' => session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
        ];
    }
}
