<?php

namespace App\Modules\Auth\Http\Controllers\Web;

use App\Support\SiteSettings;
use App\Http\Controllers\WebController;
use App\Modules\Auth\Http\Requests\GoogleSignupRequest;
use App\Modules\Auth\Http\Requests\LoginRequest;
use App\Modules\Auth\Http\Requests\RegisterRequest;
use App\Modules\Auth\Services\AuthServiceInterface;
use App\Modules\Auth\Services\GoogleAuth;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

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
            'googleLogin' => GoogleAuth::enabled(),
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

        return redirect()->intended('/');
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
            'googleLogin' => GoogleAuth::enabled(),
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

        return redirect('/'.$user->username)->with('status', 'Chào mừng bạn đến với '.SiteSettings::name().'!');
    }

    public function showGoogleSignup(Request $request)
    {
        $google = $request->session()->get('google_signup');
        if ($request->user() || ! $google) {
            return redirect($request->user() ? '/' : '/dang-ky');
        }

        return $this->responseModule($this->guestPage($request) + [
            'googleEmail' => $google['email'],
            'oldName' => (string) old('name', $google['name']),
            'oldUsername' => (string) old('username', $this->authService->suggestUsername($google['email'])),
        ], 'google');
    }

    public function googleSignup(GoogleSignupRequest $request)
    {
        $google = $request->session()->get('google_signup');
        if ($request->user() || ! $google) {
            return redirect($request->user() ? '/' : '/dang-ky');
        }
        $user = $this->authService->registerFromGoogle($google, $request->validated());
        $request->session()->forget('google_signup');
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect('/'.$user->username)->with('status', 'Chào mừng bạn đến với '.SiteSettings::name().'!');
    }

    public function showForgot(Request $request)
    {
        return $this->responseModule($this->guestPage($request), 'forgot');
    }

    public function sendResetLink(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'string', 'email', 'max:255']]);
        Password::sendResetLink(['email' => strtolower($data['email'])]);

        // Luôn trả cùng một câu: không để lộ email nào có tài khoản.
        return redirect('/quen-mat-khau')->with('status', 'Nếu email này có tài khoản, thư đặt lại mật khẩu đã được gửi. Liên kết dùng được trong 60 phút.');
    }

    public function showReset(Request $request)
    {
        return $this->responseModule($this->guestPage($request) + [
            'token' => (string) $request->query('token', ''),
            'email' => (string) old('email', $request->query('email', '')),
        ], 'reset');
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], $this->passwordMessages());
        $data['email'] = strtolower($data['email']);
        $status = Password::reset($data, fn (User $user, string $password) => $this->authService->setPassword($user, $password));

        if ($status !== Password::PASSWORD_RESET) {
            return redirect()->back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Liên kết đặt lại mật khẩu không đúng hoặc đã hết hạn. Hãy yêu cầu thư mới.']);
        }

        return redirect('/dang-nhap')->with('status', 'Đã đặt mật khẩu mới. Mời bạn đăng nhập.');
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], $this->passwordMessages());
        $this->authService->setPassword($request->user(), $data['password'], $request->session()->getId());
        $request->session()->regenerate();

        return redirect('/cai-dat')->with('status', 'Đã đổi mật khẩu. Các thiết bị khác đã được đăng xuất.');
    }

    private function guestPage(Request $request): array
    {
        return [
            'pageTheme' => 'classic',
            'authUser' => $request->user()?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
        ];
    }

    private function passwordMessages(): array
    {
        return [
            'current_password.current_password' => 'Mật khẩu hiện tại không đúng.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
        ];
    }

    public function logout(Request $request)
    {
        User::query()->whereKey($request->user()?->getKey())->toBase()->update(['last_seen_at' => null]);
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
