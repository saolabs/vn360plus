<?php

namespace App\Modules\Home\Http\Controllers\Web;

use App\Support\Downloads;
use App\Support\SiteSettings;
use App\Http\Controllers\WebController;
use App\Modules\Blast\Models\Blast;
use App\Modules\Blast\Services\BlastServiceInterface;
use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\BlogPortal\Services\ThemeGalleryService;
use App\Modules\Home\Services\CommunityService;
use App\Modules\Home\Services\DashboardService;
use App\Modules\Home\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class HomeController extends WebController
{
    protected $module = 'home';

    public function __construct(
        private PostServiceInterface $postService,
        private BlastServiceInterface $blastService,
        private FriendServiceInterface $friendService,
        private CommunityService $communityService,
        private DashboardService $dashboardService,
        private ThemeGalleryService $themeGallery,
    ) {
        parent::__construct();
    }

    public function index(Request $request): View|JsonResponse
    {
        $viewer = $request->user();
        $base = [
            'pageTheme' => $viewer ? $viewer->effectiveTheme() : 'classic',
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
        ];

        if ($viewer) {
            $friendIds = $this->friendService->friendIds($viewer);
            $feedUserIds = array_values(array_unique([(int) $viewer->getKey(), ...$friendIds]));

            $posts = $this->postService->recentVisibleForFeed($feedUserIds, $viewer, 30)
                ->map(fn (Post $post) => [
                    'key' => 'post-'.$post->getKey(),
                    'type' => 'post',
                    'type_label' => 'Bài blog mới',
                    'timestamp' => ($post->published_at ?? $post->created_at)?->getTimestamp() ?? 0,
                    'time_label' => ($post->published_at ?? $post->created_at)?->diffForHumans() ?? '',
                    'author_name' => $post->user?->effectiveDisplayName() ?? '',
                    'author_url' => $post->user ? '/'.$post->user->username : '/',
                    'title' => (string) $post->title,
                    'excerpt_html' => \App\Support\Emoticons::text($post->excerpt),
                    'url' => $post->url(),
                    'symbol' => '',
                    'content' => '',
                    'content_html' => '',
                ]);

            $blasts = $this->blastService->recentForUsers($feedUserIds, 30)
                ->map(function (Blast $blast) {
                    $mood = $blast->moodMeta();

                    return [
                        'key' => 'blast-'.$blast->getKey(),
                        'type' => 'blast',
                        'type_label' => 'Blast',
                        'timestamp' => $blast->created_at?->getTimestamp() ?? 0,
                        'time_label' => $blast->created_at?->diffForHumans() ?? '',
                        'author_name' => $blast->user?->effectiveDisplayName() ?? '',
                        'author_url' => $blast->user ? '/'.$blast->user->username : '/',
                        'title' => '',
                        'excerpt_html' => '',
                        'url' => $blast->link ? (string) $blast->link : '',
                        'reply_url' => '/blast/'.$blast->getKey(),
                        'reply_count' => $blast->replies()->count(),
                        'symbol' => $blast->symbol(),
                        'mood_type' => $mood['type'],
                        'mood_label' => $mood['label'],
                        'mood_symbol' => $mood['symbol'],
                        'content' => (string) $blast->content,
                        'content_html' => \App\Support\Emoticons::text($blast->content),
                    ];
                });

            $merged = $posts->concat($blasts)->sortByDesc('timestamp')->values();
            $page = max(1, (int) $request->query('page', 1));
            $perPage = SiteSettings::itemsPerPage(8);
            $paginator = new LengthAwarePaginator(
                $merged->forPage($page, $perPage)->values(),
                $merged->count(),
                $perPage,
                $page,
                ['path' => '/']
            );

            $blastMoods = [];
            foreach (config('yahoo360.blast_moods', []) as $k => $m) {
                $blastMoods[] = ['key' => $k, 'label' => $m['label'], 'symbol' => $m['symbol']];
            }

            return $this->responseModule([
                ...$base,
                'showDashboard' => true,
                'showWelcome' => false,
                ...$this->pageMeta('y360.home.dashboard_title'),
                ...$this->dashboardService->forMember($viewer),
                'latestBlast' => $this->blastService->latestForUser($viewer) ?? [],
                'emoticons' => $this->blastService->emoticonOptions(),
                'blastMoods' => $blastMoods,
                'feedItems' => $paginator->items(),
                'prevUrl' => $paginator->previousPageUrl() ?? '',
                'nextUrl' => $paginator->nextPageUrl() ?? '',
                'pendingRequests' => $this->friendService->pendingIncoming($viewer),
            ], 'community');
        }

        // Khách: trang chủ như 360plus gốc. Dùng chung view với Cộng đồng vì router client chọn view theo URL.
        $page = $this->communityService->pageData();

        return $this->responseModule([
            ...$base,
            'showDashboard' => false,
            'showWelcome' => true,
            ...$this->pageMeta('y360.nav.home', true),
            ...$page,
            'featuredBloggers' => array_slice($page['featuredBloggers'], 0, 4),
            'latestPosts' => array_slice($page['latestPosts'], 0, 5),
            'hotTopics' => [],
            'themeSamples' => collect($this->themeGallery->all())->take(6)
                ->map(fn (array $t) => ['slug' => $t['slug'], 'name' => $t['name']])->all(),
        ], 'community');
    }

    public function downloads(Request $request): View|JsonResponse
    {
        return $this->staticPage($request, 'downloads', ['apps' => Downloads::page(Downloads::os((string) $request->userAgent()))]);
    }

    public function downloadApp(Request $request, string $slug): View|JsonResponse
    {
        abort_unless(array_key_exists($slug, config('downloads.apps')), 404);
        $item = Downloads::app($slug, Downloads::os((string) $request->userAgent()));

        return $this->staticPage($request, 'download-app', ['item' => $item, 'pageTitle' => 'Tải '.$item['name']]);
    }

    public function about(Request $request): View|JsonResponse
    {
        return $this->staticPage($request, 'about');
    }

    public function terms(Request $request): View|JsonResponse
    {
        return $this->staticPage($request, 'terms');
    }

    public function privacy(Request $request): View|JsonResponse
    {
        return $this->staticPage($request, 'privacy');
    }

    private function staticPage(Request $request, string $view, array $data = []): View|JsonResponse
    {
        $viewer = $request->user();

        return $this->responseModule([
            'pageTheme' => $viewer ? $viewer->effectiveTheme() : 'classic',
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            ...$data,
        ], $view);
    }

    public function notices(Request $request, NotificationService $notifications): View|JsonResponse
    {
        $viewer = $request->user();
        // Lấy danh sách trước rồi mới đánh dấu đã xem, để mục mới còn được tô.
        $notices = $notifications->recent($viewer, 40);
        $notifications->markSeen($viewer);

        return $this->responseModule([
            'pageTheme' => $viewer->effectiveTheme(),
            'authUser' => $viewer->toSummaryArray(),
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'notices' => $notices,
        ], 'notices');
    }

    public function community(Request $request): View|JsonResponse
    {
        $viewer = $request->user();
        $query = mb_substr(trim((string) $request->query('q', '')), 0, 80);
        $type = (string) $request->query('type', 'post');
        $type = isset(CommunityService::SEARCH_TYPES[$type]) ? $type : 'post';
        $types = [];
        foreach (CommunityService::SEARCH_TYPES as $key => $label) {
            $types[] = ['key' => $key, 'label' => $label];
        }

        return $this->responseModule([
            'pageTheme' => $viewer ? $viewer->effectiveTheme() : 'classic',
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'showDashboard' => false,
            'showWelcome' => false,
            ...$this->pageMeta('y360.home.community_title'),
            'searchQuery' => $query,
            'searchType' => $type,
            'searchTypes' => $types,
            'results' => $query !== '' ? $this->communityService->search($query, $type) : [],
            ...$this->communityService->pageData(),
        ], 'community');
    }

    /** Trang chủ của khách lấy tiêu đề và mô tả ở Admin → SEO; client ghi lại <head> nên phải gửi kèm dữ liệu. */
    private function pageMeta(string $titleKey, bool $guestHome = false): array
    {
        $seo = SiteSettings::values('seo');
        $title = $guestHome ? (string) ($seo['meta_title'] ?? '') : '';

        return [
            'metaTitle' => $title !== '' ? $title : trans($titleKey).' — '.SiteSettings::name(),
            'metaDescription' => $guestHome ? (string) ($seo['meta_description'] ?? '') : 'Blog mỗi ngày, blogger nổi bật và bài mới nhất từ cộng đồng.',
        ];
    }
}
