<?php

namespace App\Modules\Auth\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Auth\Http\Requests\LoginRequest;
use App\Modules\Auth\Http\Requests\RegisterRequest;
use App\Modules\Auth\Services\AuthServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends WebController
{
    protected $module = 'auth';

    public function __construct(private AuthServiceInterface $authService)
    {
        parent::__construct();
    }

    public function showLogin(Request $request)
    {
        if ($request->user()) {
            return redirect('/');
        }

        return $this->responseModule([
            'pageTheme' => 'classic',
            'authUser' => [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'oldLogin' => (string) old('login', ''),
        ], 'login');
    }

    public function login(LoginRequest $request)
    {
        $key = 'login:'.strtolower((string) $request->input('login')).'|'.$request->ip();
        $ok = $this->authService->attemptLogin(
            (string) $request->validated('login'),
            (string) $request->validated('password'),
            (bool) $request->boolean('remember'),
            $key
        );

        if (! $ok) {
            return redirect('/dang-nhap')
                ->withInput($request->only('login'))
                ->withErrors(['login' => trans('y360.auth.invalid_credentials')]);
        }

        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->intended('/')->with('status', 'Đăng nhập thành công!');
    }

    public function showRegister(Request $request)
    {
        if ($request->user()) {
            return redirect('/');
        }

        return $this->responseModule([
            'pageTheme' => 'classic',
            'authUser' => [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'oldName' => (string) old('name', ''),
            'oldUsername' => (string) old('username', ''),
            'oldEmail' => (string) old('email', ''),
        ], 'register');
    }

    public function register(RegisterRequest $request)
    {
        $user = $this->authService->register($request->validated());
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect('/u/'.$user->username)->with('status', 'Chào mừng bạn đến với Yahoo 360!');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Bạn đã đăng xuất.');
    }
}
