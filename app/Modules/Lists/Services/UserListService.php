<?php

namespace App\Modules\Lists\Services;

use App\Modules\Lists\Models\UserList;
use App\Modules\Lists\Repositories\UserListRepositoryInterface;
use App\Modules\User\Models\User;
use Saola\Core\Services\ModuleService;

class UserListService extends ModuleService implements UserListServiceInterface
{
    public function __construct(private UserListRepositoryInterface $repo)
    {
        $this->repository = $repo;
        parent::__construct();
    }

    public function listsForUser(User $user): array
    {
        return $this->repo->forUser((int) $user->getKey())
            ->filter(fn (UserList $list) => ! empty($list->items))
            ->map(fn (UserList $list) => [
                'type' => (string) $list->type,
                'title' => (string) $list->title,
                'items' => array_values(array_map('strval', (array) $list->items)),
            ])
            ->values()
            ->all();
    }

    public function editableListsForUser(User $user): array
    {
        $existing = $this->repo->forUser((int) $user->getKey())->keyBy('type');
        $types = config('yahoo360.list_types', []);
        $result = [];

        foreach ($types as $type => $defaultTitle) {
            /** @var UserList|null $list */
            $list = $existing->get($type);
            $items = $list ? array_map('strval', (array) $list->items) : [];
            $result[] = [
                'type' => $type,
                'title' => $list?->title ?: $defaultTitle,
                'items_text' => implode("\n", $items),
            ];
        }

        return $result;
    }

    public function saveUserLists(User $user, array $listsInput): void
    {
        $types = config('yahoo360.list_types', []);
        $userId = (int) $user->getKey();

        foreach ($types as $type => $defaultTitle) {
            $raw = $listsInput[$type] ?? null;
            if (! is_array($raw)) {
                continue;
            }
            $title = trim((string) ($raw['title'] ?? $defaultTitle));
            if ($title === '') {
                $title = $defaultTitle;
            }
            $lines = preg_split('/\r\n|\r|\n/', (string) ($raw['items_text'] ?? '')) ?: [];
            $items = array_values(array_filter(array_map('trim', $lines), fn (string $line) => $line !== ''));

            if ($items === []) {
                $this->repo->deleteForUserType($userId, $type);
            } else {
                $this->repo->upsertForUser($userId, $type, substr($title, 0, 100), array_slice($items, 0, 20));
            }
        }
    }
}
