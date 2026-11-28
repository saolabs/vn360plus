<?php

namespace App\Modules\Blast\Services;

use App\Modules\Blast\Models\Blast;
use App\Modules\Blast\Repositories\BlastRepositoryInterface;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Saola\Core\Services\ModuleService;

class BlastService extends ModuleService implements BlastServiceInterface
{
    public function __construct(private BlastRepositoryInterface $repo)
    {
        $this->repository = $repo;
        parent::__construct();
    }

    public function postBlast(User $user, array $data): Blast
    {
        /** @var Blast */
        return $this->repo->create([
            'user_id' => $user->getKey(),
            'content' => trim((string) $data['content']),
            'icon' => (string) ($data['icon'] ?? 'smile'),
            'mood_type' => (string) ($data['mood_type'] ?? 'spoken'),
            'link' => ! empty($data['link']) ? (string) $data['link'] : null,
        ]);
    }

    public function latestForUser(User $user): ?array
    {
        return $this->repo->latestForUser((int) $user->getKey())?->toViewArray();
    }

    public function recentForUsers(array $userIds, int $limit = 30): Collection
    {
        return $this->repo->recentForUsers($userIds, $limit);
    }

    public function emoticonOptions(): array
    {
        $options = [];
        foreach (config('yahoo360.emoticons', []) as $key => $meta) {
            $options[] = [
                'key' => $key,
                'label' => $meta['label'],
                'symbol' => $meta['symbol'],
            ];
        }

        return $options;
    }
}
