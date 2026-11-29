<?php

namespace App\Modules\Home\Services;

use App\Modules\Home\Models\CommunityPick;
use App\Modules\Home\Repositories\CommunityPickRepository;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;
use Saola\Core\Services\ModuleService;

class CommunityPickService extends ModuleService
{
    public function __construct(CommunityPickRepository $repo)
    {
        $this->repository = $repo;
        parent::__construct();
    }

    /** ponytail: danh sách chọn tối đa 1000 tài khoản (giới hạn của gói admin); đông hơn thì làm ô tìm kiếm. */
    public function userOptions(Request $request, ?CommunityPick $pick = null): array
    {
        return ['' => ['label' => '—']] + User::query()->orderBy('username')->limit(999)->pluck('username', 'id')
            ->map(fn (string $username) => ['label' => $username])->all();
    }

    public function adminKind(CommunityPick $pick, Request $request): string
    {
        return $pick->kind === CommunityPick::FEATURED ? 'Blogger nổi bật' : 'Thông báo';
    }

    public function adminUser(CommunityPick $pick, Request $request): string
    {
        return (string) (User::query()->whereKey($pick->user_id)->value('username') ?? '');
    }

    public function prepareAdmin(array $values, Request $request, ?CommunityPick $pick): array
    {
        foreach (['user_id', 'title', 'body', 'url'] as $key) {
            if (($values[$key] ?? null) === '') {
                $values[$key] = null;
            }
        }

        return $values;
    }
}
