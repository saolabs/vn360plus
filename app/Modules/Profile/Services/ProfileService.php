<?php

namespace App\Modules\Profile\Services;

use App\Modules\Auth\Services\GoogleAuth;
use App\Modules\Blast\Services\BlastServiceInterface;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\Lists\Services\UserListServiceInterface;
use App\Modules\User\Models\User;
use App\Modules\Visitors\Services\VisitorServiceInterface;
use App\Support\Images;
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

        $blogSettings = $owner->blogSettingsSummary();

        return [
            'pageTheme' => $owner->effectiveTheme(),
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'owner' => [
                ...$owner->toSummaryArray(),
                'interests' => array_values((array) $owner->interests),
                'about' => (string) ($owner->about ?? ''),
                'location' => (string) ($owner->location ?? ''),
                'birthday' => $owner->birthday?->format('d/m/Y') ?? '',
                'gender' => $genderLabel,
                'header_image_url' => $owner->headerImageUrl() ?? '',
                'blog_title' => $blogSettings['blog_title'],
                'blog_description' => $blogSettings['blog_description'],
                'blog_url' => '/'.$owner->username.'/blog',
                'rss_url' => '/'.$owner->username.'/rss',
            ],
            'blogSettings' => $blogSettings,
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
        $themes = $this->themeOptionsFor($user);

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
                'intro_video' => (string) old('intro_video', (string) ($user->intro_video ?? '')),
                'show_online' => (bool) old('show_online', $user->show_online ?? true),
                'location' => (string) old('location', (string) ($user->location ?? '')),
                'birthday' => (string) old('birthday', $user->birthday?->format('Y-m-d') ?? ''),
                'gender' => (string) old('gender', (string) ($user->gender ?? '')),
                'theme' => (string) old('theme', $user->effectiveTheme()),
                'avatar_url' => $user->avatarUrl(),
                'extra_avatars' => array_map(fn (string $url, int $i) => ['slot' => $i, 'url' => $url], $user->extraAvatarUrls(), [0, 1, 2]),
                'header_image_url' => $user->headerImageUrl() ?? '',
                'is_plus' => (bool) $user->is_plus,
            ],
            'themes' => $themes,
            // #key của view không được có dấu cách nên khóa theo số thứ tự, không theo tên.
            'interests' => collect(config('yahoo360.interests', []))->values()->map(fn (string $name, int $i) => [
                'id' => $i,
                'name' => $name,
                'checked' => in_array($name, (array) old('interests', (array) $user->interests), true),
            ])->all(),
            'googleLogin' => GoogleAuth::enabled(),
            'googleLinked' => $user->google_id !== null,
            'lists' => $this->listService->editableListsForUser($user),
        ];
    }

    /** Tải lên, gỡ và đổi ảnh chính trong 3 ô ảnh hiển thị phụ. */
    private function extraAvatarChanges(User $user, array $data, ?string $main): array
    {
        $slots = array_replace(['', '', ''], (array) $user->extra_avatars);
        $before = $slots;
        foreach ($slots as $i => $path) {
            $file = $data['extra_avatars'][$i] ?? null;
            if ($file === null && empty($data['remove_avatars'][$i])) {
                continue;
            }
            $slots[$i] = $file ? Images::store($file, 'avatars', Images::AVATAR_SIDE, "extra_avatars.{$i}")['path'] : '';
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }

        $changes = [];
        $pick = isset($data['main_avatar']) ? (int) $data['main_avatar'] : -1;
        if (($slots[$pick] ?? '') !== '') {
            $changes['avatar_path'] = $slots[$pick];
            $slots[$pick] = (string) $main;
        }

        return $slots === $before ? $changes : [...$changes, 'extra_avatars' => $slots];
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
            ...(array_key_exists('show_online', $data) ? ['show_online' => (bool) $data['show_online']] : []),
            ...(array_key_exists('intro_video', $data) ? ['intro_video' => trim((string) $data['intro_video']) ?: null] : []),
            'location' => isset($data['location']) ? trim((string) $data['location']) : null,
            'birthday' => ! empty($data['birthday']) ? $data['birthday'] : null,
            'gender' => ! empty($data['gender']) ? (string) $data['gender'] : null,
            'theme' => $requestedTheme,
        ];

        if ($avatar !== null) {
            $payload['avatar_path'] = Images::store($avatar, 'avatars', Images::AVATAR_SIDE, 'avatar')['path'];
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
        }

        if ($headerImage !== null) {
            $payload['header_image_path'] = Images::store($headerImage, 'headers', field: 'header_image')['path'];
            if ($user->header_image_path) {
                Storage::disk('public')->delete($user->header_image_path);
            }
        }

        if (! empty($data['has_interests'])) {
            $payload['interests'] = array_values(array_unique($data['interests'] ?? []));
        }
        $payload += $this->extraAvatarChanges($user, $data, $payload['avatar_path'] ?? $user->avatar_path);

        $user->update($payload);

        if (isset($data['lists']) && is_array($data['lists'])) {
            $this->listService->saveUserLists($user, $data['lists']);
        }

        return $user->fresh();
    }

    public function blogSettingsPageData(User $user): array
    {
        $summary = $user->blogSettingsSummary();

        $layouts = [];
        foreach (config('yahoo360.blog_layouts', []) as $key => $label) {
            $layouts[] = ['key' => $key, 'label' => $label];
        }

        $fonts = [];
        foreach (config('yahoo360.blog_fonts', []) as $key => $label) {
            $fonts[] = ['key' => $key, 'label' => $label];
        }

        $patterns = [];
        foreach (config('yahoo360.blog_bg_patterns', []) as $key => $label) {
            $patterns[] = ['key' => $key, 'label' => $label];
        }

        $allThemes = [];
        foreach (config('yahoo360.themes', []) as $key => $meta) {
            $allThemes[] = [
                'key' => $key,
                'label' => $meta['label'],
                'plus' => (bool) ($meta['plus'] ?? false),
            ];
        }

        return [
            'pageTheme' => $user->effectiveTheme(),
            'authUser' => $user->toSummaryArray(),
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'blogSettings' => [
                'blog_title' => (string) old('blog_title', $summary['blog_title_raw']),
                'blog_description' => (string) old('blog_description', $summary['blog_description_raw']),
                'blog_signature' => (string) old('blog_signature', $summary['blog_signature']),
                'theme' => (string) old('theme', $user->effectiveTheme()),
                'blog_layout' => (string) old('blog_layout', $summary['blog_layout']),
                'blog_font' => (string) old('blog_font', $summary['blog_font']),
                'blog_bg_pattern' => (string) old('blog_bg_pattern', $summary['blog_bg_pattern']),
                'posts_per_page' => (int) old('posts_per_page', $summary['posts_per_page']),
                'default_visibility' => (string) old('default_visibility', $summary['default_visibility']),
                'default_allow_comments' => (bool) old('default_allow_comments', $summary['default_allow_comments']),
                'is_plus' => (bool) old('is_plus', $user->is_plus),
                'header_image_url' => $summary['header_image_url'],
                'show_blast' => (bool) old('show_blast', $summary['show_blast']),
                'show_about' => (bool) old('show_about', $summary['show_about']),
                'show_friends' => (bool) old('show_friends', $summary['show_friends']),
                'show_visitors' => (bool) old('show_visitors', $summary['show_visitors']),
                'show_lists' => (bool) old('show_lists', $summary['show_lists']),
                'show_tags' => (bool) old('show_tags', $summary['show_tags']),
                'show_custom_box' => (bool) old('show_custom_box', $summary['show_custom_box']),
                'custom_box_title' => (string) old('custom_box_title', $summary['custom_box_title']),
                'custom_box_content' => (string) old('custom_box_content', $summary['custom_box_content']),
                'music_title' => (string) old('music_title', $summary['music_title']),
                'music_url' => (string) old('music_url', $summary['music_url']),
            ],
            'themes' => $allThemes,
            'layouts' => $layouts,
            'fonts' => $fonts,
            'patterns' => $patterns,
            'perPageOptions' => config('yahoo360.posts_per_page_options', [5, 10, 15, 20]),
        ];
    }

    public function updateBlogSettings(User $user, array $data, ?UploadedFile $headerImage = null): User
    {
        $user = $user->fresh() ?? $user;
        $isPlus = (bool) ($data['is_plus'] ?? false);

        $themes = config('yahoo360.themes', []);
        $requestedTheme = (string) ($data['theme'] ?? 'classic');
        if (! isset($themes[$requestedTheme]) || (($themes[$requestedTheme]['plus'] ?? false) && ! $isPlus)) {
            $requestedTheme = 'classic';
        }

        $payload = [
            'blog_title' => isset($data['blog_title']) && trim((string) $data['blog_title']) !== '' ? trim((string) $data['blog_title']) : null,
            'blog_description' => isset($data['blog_description']) && trim((string) $data['blog_description']) !== '' ? trim((string) $data['blog_description']) : null,
            'blog_signature' => isset($data['blog_signature']) && trim((string) $data['blog_signature']) !== '' ? trim((string) $data['blog_signature']) : null,
            'theme' => $requestedTheme,
            'blog_font' => (string) $data['blog_font'],
            'blog_bg_pattern' => (string) $data['blog_bg_pattern'],
            'posts_per_page' => (int) $data['posts_per_page'],
            'default_visibility' => (string) $data['default_visibility'],
            'default_allow_comments' => (bool) ($data['default_allow_comments'] ?? false),
        ];

        // Bố cục và module do tab "Bố cục" / chế độ Bố trí quản lý; chỉ ghi khi form có gửi.
        if (! empty($data['blog_layout'])) {
            $payload['blog_layout'] = (string) $data['blog_layout'];
        }
        $legacy = [
            'show_blast' => (bool) ($data['show_blast'] ?? false),
            'show_about' => (bool) ($data['show_about'] ?? false),
            'show_friends' => (bool) ($data['show_friends'] ?? false),
            'show_visitors' => (bool) ($data['show_visitors'] ?? false),
            'show_lists' => (bool) ($data['show_lists'] ?? false),
            'show_tags' => (bool) ($data['show_tags'] ?? false),
            'show_custom_box' => (bool) ($data['show_custom_box'] ?? false),
            'custom_box_title' => trim((string) ($data['custom_box_title'] ?? 'Góc chủ nhà')) ?: 'Góc chủ nhà',
            'custom_box_content' => trim((string) ($data['custom_box_content'] ?? '')),
            'music_title' => trim((string) ($data['music_title'] ?? '')),
            'music_url' => trim((string) ($data['music_url'] ?? '')),
        ];
        if (array_intersect_key($data, $legacy) !== []) {
            $payload['blog_modules'] = $legacy;
        }

        if (! empty($data['remove_header_image']) && $user->header_image_path) {
            Storage::disk('public')->delete($user->header_image_path);
            $payload['header_image_path'] = null;
        }

        if ($headerImage !== null) {
            $payload['header_image_path'] = Images::store($headerImage, 'headers', field: 'header_image')['path'];
            if ($user->header_image_path) {
                Storage::disk('public')->delete($user->header_image_path);
            }
        }

        $user->forceFill(['is_plus' => $isPlus]);
        $user->update($payload);

        return $user->fresh();
    }

    private function themeOptionsFor(User $user): array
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

        return $themes;
    }
}
