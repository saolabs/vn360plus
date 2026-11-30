<?php

namespace App\Modules\Auth\Http\Requests;

/** Hoàn tất tài khoản sau khi Google xác minh: cùng luật với đăng ký thường, email lấy từ phiên chứ không từ biểu mẫu. */
class GoogleSignupRequest extends RegisterRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['email' => (string) $this->session()->get('google_signup.email', '')]);
        parent::prepareForValidation();
    }
}
