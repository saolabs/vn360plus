<?php

namespace App\Modules\Home\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Blast\Models\Blast;
use App\Modules\Blast\Services\BlastServiceInterface;
use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\Friends\Services\FriendServiceInterface;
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
                    'author_url' => $post->user ? '/u/'.$post->user->username : '/',
                    'title' => (string) $post->title,
                    'excerpt' => (string) $post->excerpt,
                    'url' => $post->url(),
                    'symbol' => '',
                    'content' => '',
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
                        'author_url' => $blast->user ? '/u/'.$blast->user->username : '/',
                        'title' => '',
                        'excerpt' => '',
                        'url' => $blast->link ? (string) $blast->link : '',
                        'symbol' => $blast->symbol(),
                        'mood_type' => $mood['type'],
                        'mood_label' => $mood['label'],
                        'mood_symbol' => $mood['symbol'],
                        'content' => (string) $blast->content,
                    ];
                });

            $merged = $posts->concat($blasts)->sortByDesc('timestamp')->values();
            $page = max(1, (int) $request->query('page', 1));
            $perPage = 15;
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
                'publicPosts' => [],
                'latestBlast' => $this->blastService->latestForUser($viewer) ?? [],
                'emoticons' => $this->blastService->emoticonOptions(),
                'blastMoods' => $blastMoods,
                'feedItems' => $paginator->items(),
                'prevUrl' => $paginator->previousPageUrl() ?? '',
                'nextUrl' => $paginator->nextPageUrl() ?? '',
                'pendingRequests' => $this->friendService->pendingIncoming($viewer),
            ], 'landing');
        }

        return $this->responseModule([
            ...$base,
            'publicPosts' => $this->postService->latestPublicPosts(12),
            'latestBlast' => [],
            'emoticons' => [],
            'blastMoods' => [],
            'feedItems' => [],
            'prevUrl' => '',
            'nextUrl' => '',
            'pendingRequests' => [],
        ], 'landing');
    }
}
