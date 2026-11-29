<?php

namespace App\Modules\Auth\Http\Controllers\Web;

use App\Modules\Auth\Services\AuthServiceInterface;
use App\Modules\Auth\Services\GoogleAuth;
use App\Modules\User\Models\User;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/** Đi thẳng ra Google rồi quay về, không phải trang SPA. */
class GoogleController
{
    public function __construct(private GoogleAuth $google) {}

    public function redirect(Request $request)
    {
        abort_unless(GoogleAuth::enabled(), 404);
        $state = Str::random(40);
        $request->session()->put('google_state', $state);

        return redirect()->away($this->google->authorizeUrl($state));
    }

    public function callback(Request $request, AuthServiceInterface $auth)
    {
        abort_unless(GoogleAuth::enabled(), 404);
        $viewer = $request->user();
        $fail = fn (string $message) => redirect($viewer ? '/cai-dat' : '/dang-nhap')->withErrors(['google' => $message]);

        $state = (string) $request->session()->pull('google_state');
        if ($state === '' || ! hash_equals($state, (string) $request->query('state')) || ! $request->query('code')) {
            return $fail('Đăng nhập Google chưa hoàn tất. Mời bạn thử lại.');
        }
        $me = $this->google->profile((string) $request->query('code'));
        if (! $me) {
            return $fail('Không xác minh được tài khoản Google. Mời bạn thử lại.');
        }

        $linked = User::query()->where('google_id', $me['sub'])->first();

        // Đang đăng nhập: bấm nút nghĩa là liên kết Google vào chính tài khoản này.
        if ($viewer) {
            if ($linked && ! $linked->is($viewer)) {
                return $fail('Tài khoản Google này đã liên kết với một tài khoản khác.');
            }
            $viewer->forceFill(['google_id' => $me['sub']])->save();

            return redirect('/cai-dat')->with('status', 'Đã liên kết tài khoản Google.');
        }

        $email = strtolower($me['email']);
        $user = $linked;
        $created = false;
        if (! $user && ($user = User::query()->where('email', $email)->first())) {
            // Đăng ký thường không xác minh email: tự nối vào tài khoản chưa xác minh là để người
            // đăng ký trước bằng email của người khác chiếm được tài khoản.
            if (! $user->email_verified_at || $user->google_id) {
                return $fail('Email này đã có tài khoản. Hãy đăng nhập bằng mật khẩu, rồi liên kết Google trong Thông tin tài khoản.');
            }
            $user->forceFill(['google_id' => $me['sub']])->save();
        }
        if (! $user) {
            $user = $auth->registerFromGoogle($me);
            $created = true;
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return $created
            ? redirect('/'.$user->username)->with('status', 'Chào mừng bạn đến với '.SiteSettings::name().'!')
            : redirect()->intended('/')->with('status', 'Đăng nhập thành công!');
    }
}
