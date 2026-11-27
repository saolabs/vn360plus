<?php

namespace App\Modules\Profile\Services;

use App\Modules\Blast\Services\BlastServiceInterface;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\Lists\Services\UserListServiceInterface;
use App\Modules\User\Models\User;
use App\Modules\Visitors\Services\VisitorServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Saola\Core\Services\ModuleService;

class ProfileService extends ModuleService implements ProfileServiceInterface
{
    public function __construct(
        private BlastServiceInterface $blastService,
        private PostServiceInterface $postService,
        private FriendServiceInterface $friendService,
        private VisitorServiceInterface $visitorService,
        private UserListServiceInterface $listService,
    ) {
        parent::__construct();
    }

    public function profilePageData(User $owner, ?User $viewer): array
    {
        $this->visitorService->record($viewer, $owner);

        $genderLabel = match ($owner->gender) {
            'nam' => 'Nam',
            'nu' => 'Nữ',
            'khac' => 'Khác',
            default => '',
        };

        return [
            'pageTheme' => $owner->effectiveTheme(),
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'owner' => [
                ...$owner->toSummaryArray(),
                'about' => (string) ($owner->about ?? ''),
                'location' => (string) ($owner->location ?? ''),
                'birthday' => $owner->birthday?->format('d/m/Y') ?? '',
                'gender' => $genderLabel,
                'header_image_url' => $owner->headerImageUrl() ?? '',
                'blog_url' => '/u/'.$owner->username.'/blog',
                'rss_url' => '/u/'.$owner->username.'/rss',
            ],
            'latestBlast' => $this->blastService->latestForUser($owner) ?? [],
            'posts' => $this->postService->recentVisibleForProfile($owner, $viewer, 5),
            'friends' => $this->friendService->friendGrid($owner, 12),
            'visitors' => $this->visitorService->recentFor($owner, 10),
            'lists' => $this->listService->listsForUser($owner),
            'relationship' => $this->friendService->relationshipStatus($viewer, $owner),
            'isOwner' => $viewer !== null && $viewer->is($owner),
        ];
    }

    public function settingsPageData(User $user): array
    {
        $themes = [];
        foreach (config('yahoo360.themes', []) as $key => $meta) {
            $locked = ($meta['plus'] ?? false) && ! $user->is_plus;
            $themes[] = [
                'key' => $key,
                'label' => $meta['label'],
                'plus' => (bool) ($meta['plus'] ?? false),
                'locked' => $locked,
            ];
        }

        return [
            'pageTheme' => $user->effectiveTheme(),
            'authUser' => $user->toSummaryArray(),
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'profile' => [
                'display_name' => (string) old('display_name', $user->effectiveDisplayName()),
                'tagline' => (string) old('tagline', (string) ($user->tagline ?? '')),
                'about' => (string) old('about', (string) ($user->about ?? '')),
                'location' => (string) old('location', (string) ($user->location ?? '')),
                'birthday' => (string) old('birthday', $user->birthday?->format('Y-m-d') ?? ''),
                'gender' => (string) old('gender', (string) ($user->gender ?? '')),
                'theme' => (string) old('theme', $user->effectiveTheme()),
                'avatar_url' => $user->avatarUrl(),
                'header_image_url' => $user->headerImageUrl() ?? '',
                'is_plus' => (bool) $user->is_plus,
            ],
            'themes' => $themes,
            'lists' => $this->listService->editableListsForUser($user),
        ];
    }

    public function updateSettings(User $user, array $data, ?UploadedFile $avatar = null, ?UploadedFile $headerImage = null): User
    {
        $user = $user->fresh() ?? $user;
        $themes = config('yahoo360.themes', []);
        $requestedTheme = (string) ($data['theme'] ?? 'classic');
        if (! isset($themes[$requestedTheme]) || (($themes[$requestedTheme]['plus'] ?? false) && ! $user->is_plus)) {
            $requestedTheme = $user->effectiveTheme();
        }

        $payload = [
            'display_name' => trim((string) $data['display_name']),
            'tagline' => isset($data['tagline']) ? trim((string) $data['tagline']) : null,
            'about' => isset($data['about']) ? trim((string) $data['about']) : null,
            'location' => isset($data['location']) ? trim((string) $data['location']) : null,
            'birthday' => ! empty($data['birthday']) ? $data['birthday'] : null,
            'gender' => ! empty($data['gender']) ? (string) $data['gender'] : null,
            'theme' => $requestedTheme,
        ];

        if ($avatar !== null) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $payload['avatar_path'] = $avatar->store('avatars', 'public');
        }

        if ($headerImage !== null && $user->is_plus) {
            if ($user->header_image_path) {
                Storage::disk('public')->delete($user->header_image_path);
            }
            $payload['header_image_path'] = $headerImage->store('headers', 'public');
        }

        $user->update($payload);

        if (isset($data['lists']) && is_array($data['lists'])) {
            $this->listService->saveUserLists($user, $data['lists']);
        }

        return $user->fresh();
    }
}
