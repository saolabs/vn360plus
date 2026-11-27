<?php

namespace App\Console\Commands;

use App\Modules\User\Models\User;
use Illuminate\Console\Command;

class Yahoo360PlusCommand extends Command
{
    protected $signature = 'y360:plus {username} {state : on hoặc off}';

    protected $description = 'Bật hoặc tắt trạng thái Yahoo 360 Plus cho thành viên';

    public function handle(): int
    {
        $username = strtolower(trim((string) $this->argument('username')));
        $state = strtolower(trim((string) $this->argument('state')));

        if (! in_array($state, ['on', 'off'], true)) {
            $this->error('Tham số state chỉ nhận "on" hoặc "off".');

            return self::FAILURE;
        }

        $user = User::query()->where('username', $username)->first();
        if (! $user) {
            $this->error("Không tìm thấy tài khoản @{$username}.");

            return self::FAILURE;
        }

        $user->forceFill(['is_plus' => $state === 'on'])->save();
        $this->info("Đã cập nhật Yahoo 360 Plus cho @{$username}: {$state}.");

        return self::SUCCESS;
    }
}
