<?php

namespace App\Modules\Blog\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Blast\Services\BlastServiceInterface;
use App\Modules\Blog\Http\Requests\StorePostRequest;
use App\Modules\Blog\Http\Requests\UpdatePostRequest;
use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\HtmlSanitizer;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\BlogPortal\Models\Folder;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\Comments\Models\Comment;
use App\Modules\Visitors\Services\VisitorServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class BlogController extends WebController
{
    protected $module = 'blog';

    public function __construct(
        private PostServiceInterface $postService,
        private HtmlSanitizer $sanitizer,
        private BlastServiceInterface $blastService,
        private VisitorServiceInterface $visitorService,
        private BlogPortalService $portal,
    ) {
        parent::__construct();
    }

    public function index(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        $author = $blog->user;
        $viewer = $request->user();
        $tagSlug = trim((string) $request->query('tag', ''));
        $folderSlug = trim((string) $request->query('folder', ''));
        $month = trim((string) $request->query('month', ''));
        $queryText = trim((string) $request->query('q', ''));
        $metrics = $this->portal->recordPageviewAndOnline($blog, $request, $viewer);

        $portalHome = $this->portal->portalHomeData($blog, $viewer, $request);
        $blogSettings = $portalHome['blogSettings'];

        $paginator = $this->postService->paginateForAuthor(
            $author,
            $viewer,
            $tagSlug !== '' ? $tagSlug : null,
            (int) $blogSettings['posts_per_page'],
            [
                'folder' => $folderSlug,
                'month' => $month,
                'q' => $queryText,
            ]
        );
        $posts = collect($paginator->items())
            ->map(fn (Post $post) => $post->toSummaryArray())
            ->values()
            ->all();

        return $this->responseModule([
            'pageTheme' => $author->effectiveTheme(),
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'pageContext' => 'blog',
            'blog' => [
                ...$portalHome['blog'],
                'pageview_count' => $metrics['pageview_count'],
                'online_count' => $metrics['online_count'],
            ],
            'audioConfig' => $portalHome['audioConfig'],
            'author' => $author->toSummaryArray(),
            'blogSettings' => $blogSettings,
            'isOwner' => $viewer !== null && $viewer->is($author),
            'latestBlast' => $portalHome['latestBlast'],
            'authorTags' => $portalHome['tags'],
            'folders' => $portalHome['folders'],
            'recentVisitors' => $portalHome['visitors'],
            'posts' => $posts,
            'activeTag' => $tagSlug,
            'activeFolder' => $folderSlug,
            'activeMonth' => $month,
            'activeQuery' => $queryText,
            'currentPage' => $paginator->currentPage(),
            'lastPage' => $paginator->lastPage(),
            'prevUrl' => $paginator->previousPageUrl() ?? '',
            'nextUrl' => $paginator->nextPageUrl() ?? '',
        ], 'index');
    }

    public function show(Request $request, string $username, string $postParam)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        $author = $blog->user;
        if (! preg_match('/^(\d+)(?:-.*)?$/', $postParam, $matches)) {
            abort(404);
        }

        $post = $this->postService->findPost((int) $matches[1]);
        if (! $post || (int) $post->user_id !== (int) $author->getKey()) {
            abort(404);
        }

        $viewer = $request->user();
        if (! Gate::forUser($viewer)->allows('view', $post)) {
            abort(404);
        }

        $sessionKey = 'viewed_posts';
        $viewed = (array) $request->session()->get($sessionKey, []);
        if (! in_array($post->getKey(), $viewed, true)) {
            $post->increment('view_count');
            $viewed[] = $post->getKey();
            $request->session()->put($sessionKey, $viewed);
            $post->refresh();
        }

        $portalHome = $this->portal->portalHomeData($blog, $viewer, $request);

        $comments = $post->comments()
            ->with('user')
            ->get()
            ->map(function (Comment $comment) use ($viewer, $post) {
                return [
                    'id' => (int) $comment->getKey(),
                    'content' => (string) $comment->content,
                    'created_label' => $comment->created_at?->format('d/m/Y H:i') ?? '',
                    'author_name' => $comment->user?->effectiveDisplayName() ?? '',
                    'author_username' => (string) ($comment->user?->username ?? ''),
                    'author_avatar' => $comment->user?->avatarUrl() ?? '/static/saola/brand/default-avatar.svg',
                    'author_url' => $comment->user ? '/u/'.$comment->user->username : '/',
                    'can_delete' => $viewer !== null && (
                        (int) $viewer->getKey() === (int) $comment->user_id
                        || (int) $viewer->getKey() === (int) $post->user_id
                    ),
                ];
            })
            ->values()
            ->all();

        $canManage = $viewer !== null && (int) $viewer->getKey() === (int) $post->user_id;

        return $this->responseModule([
            'pageTheme' => $author->effectiveTheme(),
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'pageContext' => 'blog',
            'blog' => $portalHome['blog'],
            'audioConfig' => $portalHome['audioConfig'],
            'author' => $author->toSummaryArray(),
            'blogSettings' => $portalHome['blogSettings'],
            'post' => [
                ...$post->toSummaryArray(),
                'content_html' => (string) $post->content_html,
            ],
            'comments' => $comments,
            'canManage' => $canManage,
            'canComment' => $viewer !== null && $post->allow_comments,
        ], 'show');
    }

    public function create(Request $request)
    {
        $viewer = $request->user();
        $blog = $this->portal->ensureBlogForUser($viewer);
        $defaults = $viewer->blogSettingsSummary();

        $folders = $blog->folders()->get()->map(fn (Folder $f) => [
            'id' => (int) $f->getKey(),
            'name' => (string) $f->name,
        ])->values()->all();

        return $this->responseModule([
            'pageTheme' => $viewer->effectiveTheme(),
            'authUser' => $viewer->toSummaryArray(),
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'isEdit' => false,
            'actionUrl' => '/blog',
            'folders' => $folders,
            'postData' => [
                'id' => 0,
                'folder_id' => (int) old('folder_id', 0),
                'title' => (string) old('title', ''),
                'content_html' => $this->sanitizer->clean((string) old('content_html', '')),
                'content_blocks_json' => (string) old('content_blocks', ''),
                'visibility' => (string) old('visibility', $defaults['default_visibility']),
                'mood' => (string) old('mood', ''),
                'tags' => (string) old('tags', ''),
                'allow_comments' => (bool) old('allow_comments', $defaults['default_allow_comments']),
                'is_highlighted' => (bool) old('is_highlighted', false),
            ],
            'moods' => $this->postService->moodOptions(),
        ], 'editor');
    }

    public function store(StorePostRequest $request)
    {
        $post = $this->postService->createPost($request->user(), $request->validated());

        return redirect($post->url())->with('status', trans('y360.blog.saved'));
    }

    public function edit(Request $request, int $id)
    {
        $post = $this->postService->findPost($id);
        $viewer = $request->user();
        if (! $post || ! Gate::forUser($viewer)->allows('update', $post)) {
            abort(404);
        }

        $blog = $this->portal->ensureBlogForUser($viewer);
        $folders = $blog->folders()->get()->map(fn (Folder $f) => [
            'id' => (int) $f->getKey(),
            'name' => (string) $f->name,
        ])->values()->all();

        return $this->responseModule([
            'pageTheme' => $viewer->effectiveTheme(),
            'authUser' => $viewer->toSummaryArray(),
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'isEdit' => true,
            'actionUrl' => '/blog/'.$post->getKey(),
            'folders' => $folders,
            'postData' => [
                'id' => (int) $post->getKey(),
                'folder_id' => (int) old('folder_id', (int) ($post->folder_id ?? 0)),
                'title' => (string) old('title', $post->title),
                'content_html' => $this->sanitizer->clean((string) old('content_html', $post->content_html)),
                'content_blocks_json' => (string) old('content_blocks', $post->content_blocks ? json_encode($post->content_blocks, JSON_UNESCAPED_UNICODE) : ''),
                'visibility' => (string) old('visibility', $post->visibility),
                'mood' => (string) old('mood', (string) ($post->mood ?? '')),
                'tags' => (string) old('tags', $post->tags->pluck('name')->implode(', ')),
                'allow_comments' => (bool) old('allow_comments', $post->allow_comments),
                'is_highlighted' => (bool) old('is_highlighted', $post->is_highlighted),
            ],
            'moods' => $this->postService->moodOptions(),
        ], 'editor');
    }

    public function update(UpdatePostRequest $request, int $id)
    {
        $post = $this->postService->findPost($id);
        if (! $post || ! Gate::forUser($request->user())->allows('update', $post)) {
            abort(404);
        }

        $updated = $this->postService->updatePost($post, $request->validated());

        return redirect($updated->url())->with('status', trans('y360.blog.updated'));
    }

    public function destroy(Request $request, int $id)
    {
        $post = $this->postService->findPost($id);
        if (! $post || ! Gate::forUser($request->user())->allows('delete', $post)) {
            abort(404);
        }

        $username = $request->user()->username;
        $this->postService->deletePost($post);

        return redirect('/u/'.$username.'/blog')->with('status', trans('y360.blog.deleted'));
    }

    public function rss(string $username): Response
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        $author = $blog->user;
        $posts = $this->postService->publicForRss($author, 20);

        $esc = fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $siteUrl = rtrim((string) config('app.url'), '/');
        $channelLink = $siteUrl.'/u/'.$blog->slug.'/blog';

        $itemsXml = '';
        foreach ($posts as $post) {
            $link = $siteUrl.$post->url();
            $pubDate = ($post->published_at ?? $post->created_at)?->toRssString() ?? now()->toRssString();
            $itemsXml .= "    <item>\n"
                .'      <title>'.$esc((string) $post->title)."</title>\n"
                .'      <link>'.$esc($link)."</link>\n"
                .'      <guid isPermaLink="true">'.$esc($link)."</guid>\n"
                .'      <pubDate>'.$esc($pubDate)."</pubDate>\n"
                .'      <description>'.$esc((string) $post->excerpt)."</description>\n"
                ."    </item>\n";
        }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            ."<rss version=\"2.0\">\n"
            ."  <channel>\n"
            .'    <title>'.$esc(($blog->title ?: $author->effectiveBlogTitle()).' — Yahoo 360')."</title>\n"
            .'    <link>'.$esc($channelLink)."</link>\n"
            .'    <description>'.$esc($blog->subtitle ?: $author->effectiveBlogDescription() ?: ('Nhật ký blog cá nhân của '.$author->effectiveDisplayName()))."</description>\n"
            ."    <language>vi</language>\n"
            .$itemsXml
            ."  </channel>\n"
            ."</rss>\n";

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }
}
