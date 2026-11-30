<?php

use App\Modules\User\Models\User;
use App\Support\Staff;
use Illuminate\Support\Str;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('y360:featured {username} {state=on : on hoặc off}', function (string $username, string $state) {
    $user = \App\Modules\User\Models\User::query()->where('username', strtolower($username))->first();
    if (! $user || ! in_array($state, ['on', 'off'], true)) {
        $this->error($user ? 'Trạng thái chỉ nhận on hoặc off.' : "Không có tài khoản {$username}.");

        return 1;
    }
    $key = ['kind' => 'featured', 'user_id' => $user->getKey()];
    $state === 'on'
        ? \App\Modules\Home\Models\CommunityPick::query()->firstOrCreate($key)
        : \App\Modules\Home\Models\CommunityPick::query()->where($key)->delete();
    $this->info("Blogger nổi bật {$user->username}: {$state}");
})->purpose('Chọn hoặc bỏ blogger nổi bật trên trang Cộng đồng');

Artisan::command('y360:notice {title? : Tiêu đề thông báo} {--body=} {--url=} {--delete= : ID thông báo cần xóa}', function (?string $title = null) {
    $notices = \App\Modules\Home\Models\CommunityPick::query()->where('kind', 'notice');
    if ($id = $this->option('delete')) {
        $this->info($notices->whereKey($id)->delete() ? "Đã xóa thông báo #{$id}" : "Không có thông báo #{$id}");

        return 0;
    }
    if (! $title) {
        $this->table(['ID', 'Tiêu đề', 'Liên kết'], $notices->latest('id')->get()->map(fn ($n) => [$n->id, $n->title, $n->url]));

        return 0;
    }
    $url = (string) $this->option('url');
    if ($url !== '' && ! preg_match('~^(https?://|/(?!/))~i', $url)) {
        $this->error('Liên kết phải bắt đầu bằng http://, https:// hoặc /');

        return 1;
    }
    $notice = \App\Modules\Home\Models\CommunityPick::query()->create([
        'kind' => 'notice', 'title' => mb_substr($title, 0, 160),
        'body' => mb_substr((string) $this->option('body'), 0, 600) ?: null, 'url' => $url ?: null,
    ]);
    $this->info("Đã đăng thông báo #{$notice->id}");
})->purpose('Đăng, liệt kê hoặc xóa thông báo của Biên tập viên');

Artisan::command('y360:role {username} {role : admin, editor hoặc none}', function (string $username, string $role) {
    $roles = ['admin' => [Staff::ADMIN], 'editor' => [Staff::EDITOR], 'none' => []];
    $user = User::query()->where('username', Str::lower($username))->first();
    if (! $user || ! array_key_exists($role, $roles)) {
        $this->error($user ? 'Vai trò phải là admin, editor hoặc none.' : 'Không tìm thấy người dùng.');

        return 1;
    }
    Staff::syncRoles();
    $user->syncRoles(...$roles[$role]);
    $this->info($role === 'none' ? "Đã gỡ mọi vai trò của {$user->username}." : "{$user->username} giờ là {$roles[$role][0]}.");

    return 0;
})->purpose('Cấp hoặc gỡ vai trò quản trị cho một tài khoản');


Artisan::command('y360:downloads:sync', function () {
    $failed = 0;
    foreach (array_keys(config('downloads.apps')) as $slug) {
        try {
            $this->info("{$slug}: ".\App\Support\Downloads::sync($slug));
        } catch (\Throwable $e) {
            // Bản đã chép trước đó vẫn dùng được.
            $this->error("{$slug}: {$e->getMessage()}");
            $failed = 1;
        }
    }

    return $failed;
})->purpose('Chép bộ cài mới nhất từ GitHub về trang Tải về');
