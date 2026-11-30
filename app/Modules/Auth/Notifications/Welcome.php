<?php

namespace App\Modules\Auth\Notifications;

use App\Modules\User\Models\User;
use App\Support\SiteSettings;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Thư chào mừng gửi một lần khi tạo tài khoản. Liên kết dựng từ APP_URL, không theo Host của request. */
class Welcome extends Notification
{
    public function via(User $user): array
    {
        return ['mail'];
    }

    public function toMail(User $user): MailMessage
    {
        $home = rtrim((string) config('app.url'), '/').'/'.$user->username;

        return (new MailMessage)
            ->subject('Chào mừng bạn đến với cộng đồng 360plus')
            ->greeting('Chào '.$user->effectiveDisplayName().',')
            ->line('Tài khoản '.$user->username.' đã được tạo. Chào mừng bạn đến với cộng đồng 360plus trên '.SiteSettings::name().'!')
            ->line('Trang blog của bạn đã sẵn sàng: viết bài đầu tiên, treo ảnh, đổi giao diện và kết bạn với mọi người.')
            ->action('Vào blog của tôi', $home)
            ->line('Nếu bạn không đăng ký tài khoản này, hãy bỏ qua thư.')
            ->salutation('Thân mến');
    }
}
