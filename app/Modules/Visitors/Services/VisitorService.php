<?php

namespace App\Modules\Visitors\Services;

use App\Modules\User\Models\User;
use App\Modules\Visitors\Models\ProfileVisit;
use App\Modules\Visitors\Repositories\VisitorRepositoryInterface;
use Saola\Core\Services\ModuleService;

class VisitorService extends ModuleService implements VisitorServiceInterface
{
    public function __construct(private VisitorRepositoryInterface $repo)
    {
        $this->repository = $repo;
        parent::__construct();
    }

    public function record(?User $viewer, User $profileOwner): void
    {
        if (! $viewer || $viewer->is($profileOwner)) {
            return;
        }

        $this->repo->recordVisit((int) $profileOwner->getKey(), (int) $viewer->getKey());
    }

    public function recentFor(User $profileOwner, int $limit = 10): array
    {
        return $this->repo->recentVisitors((int) $profileOwner->getKey(), $limit)
            ->filter(fn (ProfileVisit $visit) => $visit->visitor !== null)
            ->map(fn (ProfileVisit $visit) => [
                ...$visit->visitor->toSummaryArray(),
                'visited_label' => $visit->visited_at?->diffForHumans() ?? '',
            ])
            ->values()
            ->all();
    }
}
