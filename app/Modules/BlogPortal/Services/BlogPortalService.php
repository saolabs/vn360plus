<?php

namespace App\Modules\BlogPortal\Services;

use App\Support\SiteSettings;
use App\Modules\Blast\Services\BlastServiceInterface;
use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\BlogPortal\Models\Blog;
use App\Modules\BlogPortal\Models\BlogModule;
use App\Modules\BlogPortal\Models\BlogReport;
use App\Modules\BlogPortal\Models\BlogTheme;
use App\Modules\BlogPortal\Models\FavoriteBlog;
use App\Modules\BlogPortal\Models\Folder;
use App\Modules\BlogPortal\Models\GuestbookEntry;
use App\Modules\BlogPortal\Models\LayoutRevision;
use App\Modules\BlogPortal\Models\MediaAsset;
use App\Modules\BlogPortal\Models\Testimonial;
use App\Modules\Reviews\Models\Review;
use App\Modules\Comments\Models\Comment;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\Lists\Services\UserListServiceInterface;
use App\Modules\User\Models\User;
use App\Modules\Visitors\Services\VisitorServiceInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BlogPortalService
{
    public function __construct(
        private LayoutSchemaService $layoutSchema,
        private CssAstSanitizer $cssSanitizer,
        private BlockDocumentService $blocks,
        private AudioProviderService $audio,
        private MediaAssetService $media,
        private BlastServiceInterface $blastService,
        private PostServiceInterface $postService,
        private FriendServiceInterface $friendService,
        private VisitorServiceInterface $visitorService,
        private UserListServiceInterface $listService,
    ) {
    }

    /**
     * Bảo đảm mỗi người dùng luôn có đầy đủ Blog Portal (blogs + blog_themes + blog_modules + revision ban đầu).
     */
    public function ensureBlogForUser(User $user): Blog
    {
        $blog = Blog::query()->where('user_id', $user->getKey())->first();
        if (! $blog) {
            $preset = $this->layoutSchema->resolvePreset((string) ($user->blog_layout ?: LayoutSchemaService::PRESET_DEFAULT));
            $defs = $this->layoutSchema->defaultModulesDefinition();

            $legacyModules = $user->blogModulesConfig();

            $blog = Blog::query()->create([
                'user_id' => $user->getKey(),
                'slug' => strtolower((string) $user->username),
                'title' => $user->effectiveBlogTitle(),
                'subtitle' => $user->effectiveBlogDescription(),
                'profile_meta' => [
                    'signature' => (string) ($user->blog_signature ?? ''),
                    'posts_per_page' => (int) ($user->posts_per_page ?: 10),
                    'default_visibility' => (string) ($user->default_visibility ?: 'public'),
                    'default_allow_comments' => (bool) ($user->default_allow_comments ?? true),
                ],
                'layout_preset' => $preset,
                'layout_schema' => $this->layoutSchema->defaultSchema($preset),
                'audio_config' => $this->audio->inferFromLegacy(
                    (string) ($legacyModules['music_title'] ?? ''),
                    (string) ($legacyModules['music_url'] ?? '')
                ),
                'pageview_count' => 0,
            ]);

            $themeKey = $user->effectiveTheme();
            $tokens = $this->defaultTokensForTheme($themeKey, [
                'blog_font' => (string) ($user->blog_font ?: 'tahoma'),
                'blog_bg_pattern' => (string) ($user->blog_bg_pattern ?: 'none'),
            ]);

            $theme = BlogTheme::query()->create([
                'blog_id' => $blog->getKey(),
                'base_preset_id' => $themeKey,
                'design_tokens' => $tokens,
                'raw_custom_css' => '',
                'sanitized_css' => '',
                'css_hash' => hash('sha256', ''),
            ]);

            $blog->forceFill(['active_theme_id' => $theme->getKey()])->save();

            $visibilityMap = [
                'blast' => (bool) ($legacyModules['show_blast'] ?? true),
                'about_blog' => (bool) ($legacyModules['show_about'] ?? true),
                'friends' => (bool) ($legacyModules['show_friends'] ?? true),
                'visitors' => (bool) ($legacyModules['show_visitors'] ?? true),
                'lists' => (bool) ($legacyModules['show_lists'] ?? true),
                'tags' => (bool) ($legacyModules['show_tags'] ?? true),
            ];

            foreach ($defs as $def) {
                $visible = $visibilityMap[$def['module_type']] ?? $def['is_visible'];
                BlogModule::query()->create([
                    'blog_id' => $blog->getKey(),
                    'module_key' => $def['module_key'],
                    'module_type' => $def['module_type'],
                    'title' => $def['title'],
                    'hide_title' => $def['hide_title'],
                    'config' => $def['config'],
                    'is_visible' => $visible,
                ]);
            }

            if (! empty($legacyModules['show_custom_box']) && ! empty($legacyModules['custom_box_content'])) {
                $doc = $this->blocks->fromLegacyText((string) $legacyModules['custom_box_content']);
                $custom = BlogModule::query()->create([
                    'blog_id' => $blog->getKey(),
                    'module_key' => 'custom_1',
                    'module_type' => 'custom_rich',
                    'title' => (string) ($legacyModules['custom_box_title'] ?: 'Góc chủ nhà'),
                    'hide_title' => false,
                    'config' => [
                        'document' => $doc,
                        'rendered_html' => $this->blocks->renderToSafeHtml($doc),
                    ],
                    'is_visible' => true,
                ]);
                $schema = $blog->layout_schema;
                $schema['zones']['col_right'][] = $custom->module_key;
                $blog->layout_schema = $this->layoutSchema->normalizeSchema(
                    $schema,
                    $preset,
                    $blog->modules()->pluck('module_key')->all()
                );
                $blog->save();
            }

            LayoutRevision::query()->create([
                'blog_id' => $blog->getKey(),
                'layout_preset' => $blog->layout_preset,
                'layout_schema' => $blog->layout_schema,
                'created_at' => now(),
            ]);
        }

        return $blog->fresh(['user', 'activeTheme', 'modules', 'folders']);
    }

    public function resolveBySlugOrUsername(string $slugOrUsername): ?Blog
    {
        $needle = strtolower(trim($slugOrUsername));
        if ($needle === '') {
            return null;
        }

        $blog = Blog::query()->where('slug', $needle)->first();
        if ($blog) {
            return $this->ensureBlogForUser($blog->user);
        }

        $user = User::query()->where('username', $needle)->first();
        if (! $user) {
            return null;
        }

        return $this->ensureBlogForUser($user);
    }

    /**
     * Gỡ cache tức thì theo cơ chế read-your-own-writes tương đương updateTag("blog:" + slug).
     */
    public function invalidateBlogCache(Blog $blog): void
    {
        $versionKey = 'y360:blog:v:'.$blog->getKey();
        $next = ((int) Cache::get($versionKey, 1)) + 1;
        Cache::forever($versionKey, $next);
        Cache::forget("y360:blog:theme_css:{$blog->getKey()}");
        Cache::forget("y360:blog:modules:{$blog->getKey()}");
    }

    public function invalidateUserBlog(int $userId): void
    {
        Blog::query()->where('user_id', $userId)->get()->each(fn (Blog $blog) => $this->invalidateBlogCache($blog));
    }

    public function cacheVersion(Blog $blog): int
    {
        return (int) Cache::get('y360:blog:v:'.$blog->getKey(), 1);
    }

    public function themeCssUrl(Blog $blog): string
    {
        $theme = $blog->activeTheme;
        $hash = substr((string) ($theme?->css_hash ?: sha1((string) ($theme?->updated_at ?? ''))), 0, 12);
        $ver = $this->cacheVersion($blog);

        return '/'.$blog->slug.'/theme.css?v='.$ver.'-'.$hash;
    }

    public function recordPageviewAndOnline(Blog $blog, Request $request, ?User $viewer): array
    {
        if ($request->hasSession()) {
            // Mỗi phiên tính một lượt cho mỗi blog mỗi ngày.
            $seen = (array) $request->session()->get('y360_viewed_blogs', []);
            $mark = $blog->getKey().'@'.today()->toDateString();
            if (! in_array($mark, $seen, true)) {
                $blog->increment('pageview_count');
                $day = ['blog_id' => $blog->getKey(), 'day' => today()->toDateString()];
                DB::table('blog_daily_stats')->insertOrIgnore($day + ['views' => 0]);
                DB::table('blog_daily_stats')->where($day)->increment('views');
                $seen[] = $mark;
                $request->session()->put('y360_viewed_blogs', $seen);
                $blog->refresh();
            }
        }

        $visitorToken = $viewer ? 'u:'.$viewer->getKey() : 's:'.sha1($request->ip().'|'.$request->userAgent());
        $onlineKey = 'y360:online:'.$blog->getKey();
        $map = (array) Cache::get($onlineKey, []);
        $cutoff = now()->subMinutes(5)->getTimestamp();
        $map = array_filter($map, fn ($ts) => is_int($ts) && $ts >= $cutoff);
        $map[$visitorToken] = now()->getTimestamp();
        Cache::put($onlineKey, $map, now()->addMinutes(10));

        return [
            'pageview_count' => (int) $blog->pageview_count,
            'online_count' => max(1, count($map)),
        ];
    }

    /** @return list<array{key: string, label: string, value: int}> */
    private function blogStats(Blog $blog, ?User $viewer): array
    {
        $views = fn ($day) => (int) DB::table('blog_daily_stats')->where('blog_id', $blog->getKey())->where('day', $day->toDateString())->value('views');
        $posts = Post::query()->where('user_id', $blog->user_id)->visibleTo($viewer);

        return array_map(fn (array $row) => ['key' => $row[0], 'label' => $row[1], 'value' => $row[2]], [
            ['today', 'Hôm nay', $views(today())],
            ['yesterday', 'Hôm qua', $views(today()->subDay())],
            ['posts', 'Bài viết', (clone $posts)->count()],
            ['comments', 'Lời bình', Comment::query()->whereIn('post_id', (clone $posts)->select('id'))->count()],
            ['photos', 'Hình ảnh', $this->visiblePhotos($blog, $viewer)->count()],
        ]);
    }

    /**
     * Xây dựng Design Tokens (tầng 1) + Sanitized Custom CSS với AST Prefixing + @scope (tầng 2).
     */
    public function buildThemeCss(Blog $blog, ?string $previewCss = null): string
    {
        $blog->loadMissing(['user', 'activeTheme']);
        // Xem thử: thay cả màu đã chọn lẫn CSS riêng bằng nền mặc định cộng CSS xem thử.
        $theme = $previewCss === null ? $blog->activeTheme : null;
        $user = $blog->user;

        $baseId = $previewCss === null ? (string) ($theme?->base_preset_id ?? $user->effectiveTheme()) : 'classic';
        $tokens = array_merge(
            $this->defaultTokensForTheme($baseId),
            is_array($theme?->design_tokens) ? $theme->design_tokens : []
        );

        $cursorKey = (string) ($tokens['blog_cursor'] ?? 'auto');
        $cursorCss = (string) (config("yahoo360.cursors.{$cursorKey}.css") ?? 'auto');
        if ($cursorKey === 'custom' && ! empty($tokens['custom_cursor_url']) && str_starts_with((string) $tokens['custom_cursor_url'], '/storage/')) {
            $cleanUrl = str_replace(['"', ')', '(', "'"], '', (string) $tokens['custom_cursor_url']);
            $cursorCss = "url(\"{$cleanUrl}\") 4 4, auto";
        }

        $bgImageCss = 'none';
        if (! empty($tokens['blog_bg_image']) && str_starts_with((string) $tokens['blog_bg_image'], '/storage/')) {
            $cleanBg = str_replace(['"', ')', '(', "'"], '', (string) $tokens['blog_bg_image']);
            $bgImageCss = "url(\"{$cleanBg}\")";
        }

        $fontMap = [
            'tahoma' => 'Tahoma, Verdana, "Segoe UI", Arial, sans-serif',
            'georgia' => 'Georgia, "Times New Roman", serif',
            'courier' => '"Courier New", Consolas, monospace',
            'system' => 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
        ];
        $fontFamily = $fontMap[(string) ($tokens['blog_font'] ?? $user->blog_font ?? 'tahoma')] ?? $fontMap['tahoma'];

        $surfaceOpacity = is_numeric($tokens['module_opacity'] ?? null)
            ? max(0.3, min(1.0, (float) $tokens['module_opacity']))
            : null;
        $surfaceBg = $this->sanitizeCssValue((string) ($tokens['module_surface_bg'] ?? 'rgba(255, 255, 255, 0.96)'), 'rgba(255, 255, 255, 0.96)');
        if ($surfaceOpacity !== null && preg_match('/^#([0-9a-f]{6})$/i', $surfaceBg, $hm)) {
            [$r, $g, $b] = sscanf($hm[1], '%02x%02x%02x');
            $surfaceBg = sprintf('rgba(%d, %d, %d, %.2f)', $r, $g, $b, $surfaceOpacity);
        }

        $bgAttachment = ($tokens['blog_bg_attachment'] ?? 'scroll') === 'fixed' ? 'fixed' : 'scroll';
        $blur = preg_match('/^\d{1,2}px$/', (string) ($tokens['module_backdrop_blur'] ?? '0px'))
            ? (string) $tokens['module_backdrop_blur']
            : '0px';

        $css = "#blog-canvas[data-blog-id=\"{$blog->getKey()}\"] {\n"
            .'  --blog-bg-color: '.$this->sanitizeCssValue((string) ($tokens['blog_bg_color'] ?? '#eef2f9'), '#eef2f9').";\n"
            ."  --blog-bg-image: {$bgImageCss};\n"
            ."  --blog-bg-attachment: {$bgAttachment};\n"
            ."  --module-surface-bg: {$surfaceBg};\n"
            ."  --module-backdrop-blur: {$blur};\n"
            .'  --module-title-color: '.$this->sanitizeCssValue((string) ($tokens['module_title_color'] ?? '#dde6f5'), '#dde6f5').";\n"
            .'  --module-title-text-color: '.$this->sanitizeCssValue((string) ($tokens['module_title_text_color'] ?? '#1e3a8a'), '#1e3a8a').";\n"
            .'  --blog-text-color: '.$this->sanitizeCssValue((string) ($tokens['blog_text_color'] ?? '#1f2937'), '#1f2937').";\n"
            .'  --blog-link-color: '.$this->sanitizeCssValue((string) ($tokens['blog_link_color'] ?? '#1d4ed8'), '#1d4ed8').";\n"
            .'  --blog-border-color: '.$this->sanitizeCssValue((string) ($tokens['blog_border_color'] ?? '#b9c9e4'), '#b9c9e4').";\n"
            ."  --blog-font-family: {$fontFamily};\n"
            ."  --blog-cursor: {$cursorCss};\n"
            ."}\n";

        $sanitizedCustom = $previewCss ?? (string) ($theme?->sanitized_css ?? '');
        if ($sanitizedCustom !== '') {
            $css .= "\n".$sanitizedCustom."\n";
        }

        return $css;
    }

    /**
     * Dựng toàn bộ dữ liệu Portal đa cột + module cho trang chủ Blog 360° Plus (/{slug}).
     */
    public function portalHomeData(Blog $blog, ?User $viewer, Request $request): array
    {
        $owner = $blog->user;
        $this->visitorService->record($viewer, $owner);
        $metrics = $this->recordPageviewAndOnline($blog, $request, $viewer);

        $isOwner = $viewer !== null && $viewer->is($owner);
        $blogSettings = $this->effectiveBlogSummary($blog, $owner);

        $modulesCollection = $blog->modules()->get()->keyBy('module_key');
        $validKeys = $modulesCollection->keys()->all();
        $schema = $this->layoutSchema->normalizeSchema(
            is_array($blog->layout_schema) ? $blog->layout_schema : [],
            (string) $blog->layout_preset,
            $validKeys
        );

        // Shared dataset for module payloads
        $recentPosts = $this->postService->recentVisibleForProfile($owner, $viewer, (int) $blogSettings['posts_per_page']);
        $latestBlast = $this->blastService->latestForUser($owner) ?? [];
        $friends = $this->friendService->friendGrid($owner, 12);
        $visitors = $this->visitorService->recentFor($owner, 10);
        $lists = $this->listService->listsForUser($owner);
        $tags = $this->postService->visibleTagsForAuthor($owner, $viewer);
        $folders = $this->foldersWithCounts($blog, $viewer);
        $calendar = $this->buildCalendar($blog, $viewer);
        $recentComments = $this->recentCommentsOnAuthor($owner, $viewer, 5);
        $guestbook = $this->guestbookSummaries($blog, $viewer, 5);
        $favorites = $this->favoriteBlogSummaries($blog);
        $audioConfig = $this->normalizedAudio($blog);

        $bannerWidth = null;
        $bannerHeight = null;
        if ($owner->header_image_path) {
            $asset = $owner->hasOne(\App\Modules\BlogPortal\Models\MediaAsset::class, 'user_id')
                ->where('path', $owner->header_image_path)
                ->first();
            $bannerWidth = $asset?->width;
            $bannerHeight = $asset?->height;
        }

        [$moodStrip, $moodNav] = $this->moodPage($blog, $viewer, max(1, (int) $request->query('tam_trang', 1)));

        $modulePayloads = [];
        foreach ($modulesCollection as $key => $mod) {
            $domId = match ($mod->module_type) {
                'folders' => 'folder',
                'calendar' => 'calendar',
                'recent_comments' => 'comment_new',
                default => 'mod-'.$mod->module_key,
            };

            $modulePayloads[$key] = [
                'dom_id' => $domId,
                'module_key' => $mod->module_key,
                'module_type' => $mod->module_type,
                'title' => $mod->title,
                'hide_title' => (bool) $mod->hide_title,
                'is_visible' => (bool) $mod->is_visible,
                'config' => is_array($mod->config) ? $mod->config : [],
                ...($mod->module_type === 'moods' ? $moodNav : []),
            ];
        }

        $renderedZones = [];
        foreach (['top', 'col_left', 'col_main', 'col_right', 'bottom'] as $zoneName) {
            $list = [];
            foreach ($schema['zones'][$zoneName] ?? [] as $mKey) {
                if (isset($modulePayloads[$mKey])) {
                    $list[] = $modulePayloads[$mKey];
                }
            }
            $renderedZones[$zoneName] = $list;
        }

        $isFavorite = false;
        if ($viewer && ! $isOwner) {
            $viewerBlog = $this->ensureBlogForUser($viewer);
            $isFavorite = FavoriteBlog::query()
                ->where('blog_id', $viewerBlog->getKey())
                ->where('target_blog_id', $blog->getKey())
                ->exists();
        }

        $presets = [];
        foreach (config('yahoo360.portal_layouts', []) as $k => $meta) {
            $presets[] = ['key' => $k, 'label' => $meta['label'], 'columns' => $meta['columns'], 'widths' => $meta['widths']];
        }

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
            'pageContext' => 'home',
            'blog' => [
                'id' => (int) $blog->getKey(),
                'slug' => (string) $blog->slug,
                'title' => (string) $blog->title,
                'subtitle' => (string) ($blog->subtitle ?? ''),
                'layout_preset' => $schema['preset'],
                'active_columns' => $schema['activeColumns'],
                'column_widths' => $schema['columnWidths'],
                'css_url' => $this->themeCssUrl($blog),
                'pageview_count' => $metrics['pageview_count'],
                'online_count' => $metrics['online_count'],
                'stats' => $this->blogStats($blog, $viewer),
                'home_url' => '/'.$blog->slug,
                'entries_url' => '/'.$blog->slug.'/blog',
                'guestbook_url' => '/'.$blog->slug.'/guestbook',
                'profile_url' => '/'.$blog->slug.'/profile',
                'rss_url' => '/'.$blog->slug.'/rss',
                'banner_width' => $bannerWidth ?? 960,
                'banner_height' => $bannerHeight ?? 200,
            ],
            'layoutSchema' => $schema,
            'zones' => $renderedZones,
            'layoutPresets' => $presets,
            'canUndoLayout' => $blog->layoutRevisions()->count() > 1,
            'audioConfig' => $audioConfig,
            'owner' => [
                ...$owner->toSummaryArray(),
                'interests' => array_values((array) $owner->interests),
                'extra_avatars' => array_values(array_filter($owner->extraAvatarUrls())),
                'about' => (string) ($owner->about ?? ''),
                'video_id' => \App\Modules\Blog\Services\VideoEmbed::id($owner->intro_video),
                'location' => (string) ($owner->location ?? ''),
                'birthday' => $owner->birthday?->format('d/m/Y') ?? '',
                'gender' => $genderLabel,
                'header_image_url' => $owner->headerImageUrl() ?? '',
                'blog_title' => $blogSettings['blog_title'],
                'blog_description' => $blogSettings['blog_description'],
                'blog_url' => '/'.$blog->slug.'/blog',
                'rss_url' => '/'.$blog->slug.'/rss',
            ],
            'blogSettings' => $blogSettings,
            'latestBlast' => $latestBlast,
            'posts' => $recentPosts,
            'friends' => $friends,
            'visitors' => $visitors,
            'lists' => $lists,
            'tags' => $tags,
            'folders' => $folders,
            'calendar' => $calendar,
            'recentComments' => $recentComments,
            'guestbookEntries' => $guestbook,
            'favoriteBlogs' => $favorites,
            'photos' => array_slice($this->albumPhotos($blog, $viewer), 0, 6),
            'moodStrip' => $moodStrip,
            'relationship' => $relationship = $this->friendService->relationshipStatus($viewer, $owner),
            'ownerOnline' => $relationship['status'] === 'accepted' && $owner->isOnline(),
            'isFavorite' => $isFavorite,
            'isOwner' => $isOwner,
            // Hộp thoại "Đổi theme" ngay trên blog, chỉ chủ blog cần dữ liệu này.
            'themeEditor' => $isOwner ? $this->themeEditorData($blog, $owner) : [],
        ];
    }

    private function themeEditorData(Blog $blog, User $owner): array
    {
        $current = $owner->effectiveTheme();
        $theme = $blog->activeTheme;
        $tokens = array_merge(
            $this->defaultTokensForTheme((string) ($theme?->base_preset_id ?? $current)),
            is_array($theme?->design_tokens) ? $theme->design_tokens : []
        );
        $hex = fn ($value) => preg_match('/^#[0-9a-f]{6}$/i', (string) $value) === 1;

        $themes = [];
        foreach (config('yahoo360.themes', []) as $key => $meta) {
            $look = $this->defaultTokensForTheme($key);
            $themes[] = [
                'key' => $key,
                'label' => $meta['label'],
                'locked' => (bool) ($meta['plus'] ?? false) && ! $owner->is_plus,
                'current' => $key === $current,
                'bg' => $hex($look['blog_bg_color']) ? $look['blog_bg_color'] : '#eeeeee',
                'head' => $hex($look['module_title_color']) ? $look['module_title_color'] : '#cccccc',
                'link' => $hex($look['blog_link_color']) ? $look['blog_link_color'] : '#1d4ed8',
            ];
        }

        // Ô chọn màu chỉ nhận mã #rrggbb; màu kiểu khác không đưa ra để khỏi bị ghi đè thành đen.
        $colors = [];
        foreach ([
            'blog_bg_color' => 'Nền trang',
            'module_title_color' => 'Nền tiêu đề khung',
            'module_title_text_color' => 'Chữ tiêu đề khung',
            'blog_text_color' => 'Chữ nội dung',
            'blog_link_color' => 'Liên kết',
            'blog_border_color' => 'Viền khung',
        ] as $name => $label) {
            if ($hex($tokens[$name] ?? '')) {
                $colors[] = ['name' => $name, 'label' => $label, 'value' => (string) $tokens[$name]];
            }
        }

        return [
            'current' => $current,
            'themes' => $themes,
            'colors' => $colors,
            'css' => (string) ($theme?->raw_custom_css ?? ''),
        ];
    }

    private const MOODS_PER_PAGE = 14;

    /** Dải tâm trạng (cũ → mới) của một trang; mũi tên dẫn sang trang cũ hơn / mới hơn. */
    private function moodPage(Blog $blog, ?User $viewer, int $page): array
    {
        $posts = Post::query()->with('user')->where('user_id', $blog->user_id)->visibleTo($viewer)
            ->whereNotNull('mood')->where('mood', '!=', '')
            ->orderByDesc('published_at')->orderByDesc('id')
            ->skip((min($page, 1000) - 1) * self::MOODS_PER_PAGE)->take(self::MOODS_PER_PAGE + 1)->get();
        $url = fn (int $n) => '/'.$blog->slug.($n > 1 ? '?tam_trang='.$n : '');

        return [
            $posts->take(self::MOODS_PER_PAGE)->reverse()->map(fn (Post $p) => $p->toSummaryArray())->values()->all(),
            [
                'older_url' => $posts->count() > self::MOODS_PER_PAGE ? $url($page + 1) : '',
                'newer_url' => $page > 1 ? $url($page - 1) : '',
            ],
        ];
    }

    public function guestbookPageData(Blog $blog, ?User $viewer, Request $request): array
    {
        $owner = $blog->user;
        $this->visitorService->record($viewer, $owner);
        $metrics = $this->recordPageviewAndOnline($blog, $request, $viewer);
        $isOwner = $viewer !== null && $viewer->is($owner);

        return [
            'pageTheme' => $owner->effectiveTheme(),
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'pageContext' => 'guestbook',
            'blog' => [
                'id' => (int) $blog->getKey(),
                'slug' => (string) $blog->slug,
                'title' => (string) $blog->title,
                'subtitle' => (string) ($blog->subtitle ?? ''),
                'css_url' => $this->themeCssUrl($blog),
                'pageview_count' => $metrics['pageview_count'],
                'online_count' => $metrics['online_count'],
                'home_url' => '/'.$blog->slug,
                'entries_url' => '/'.$blog->slug.'/blog',
                'guestbook_url' => '/'.$blog->slug.'/guestbook',
                'profile_url' => '/'.$blog->slug.'/profile',
            ],
            'owner' => $owner->toSummaryArray(),
            'blogSettings' => $this->effectiveBlogSummary($blog, $owner),
            'audioConfig' => $this->normalizedAudio($blog),
            'guestbookEntries' => $this->guestbookSummaries($blog, $viewer, 50),
            'isOwner' => $isOwner,
        ];
    }

    /** Ảnh người xem được thấy trong blog, theo quyền của từng album. */
    public function visiblePhotos(Blog $blog, ?User $viewer): Builder
    {
        $hidden = app(AlbumAccess::class)->hidden($blog, $viewer);

        return MediaAsset::query()
            ->where('blog_id', $blog->getKey())
            ->where('kind', 'photo')
            ->when($hidden !== [], fn ($q) => $q->where(fn ($w) => $w->whereNull('album')->orWhereNotIn('album', $hidden)));
    }

    /**
     * Mới nhất trước.
     *
     * @return list<array<string, mixed>>
     */
    public function albumPhotos(Blog $blog, ?User $viewer, ?string $album = null): array
    {
        return $this->visiblePhotos($blog, $viewer)
            ->when($album !== null && $album !== '', fn ($q) => $q->where('album', $album))
            ->withCount('comments')
            ->latest('id')
            ->limit(200)
            ->get()
            ->map(fn (MediaAsset $a) => [
                'id' => (int) $a->getKey(),
                'url' => $a->url(),
                'page_url' => '/'.$blog->slug.'/album/'.$a->getKey(),
                'comment_count' => (int) $a->comments_count,
                'album' => (string) $a->album,
                'caption' => (string) $a->caption,
                'width' => (int) $a->width,
                'height' => (int) $a->height,
            ])
            ->values()
            ->all();
    }

    public function albumPageData(Blog $blog, ?User $viewer, Request $request): array
    {
        $base = $this->guestbookPageData($blog, $viewer, $request);
        unset($base['guestbookEntries']);
        $active = trim((string) $request->query('album', ''));
        $settings = app(AlbumAccess::class)->settings($blog);
        $order = array_column(app(AlbumManager::class)->all($blog), 'position', 'name');

        return [
            ...$base,
            'pageContext' => 'album',
            'activeAlbum' => $active,
            'albumNames' => $viewer?->getKey() === $blog->user_id ? array_column(app(AlbumManager::class)->all($blog), 'name') : [],
            'albums' => $this->visiblePhotos($blog, $viewer)->whereNotNull('album')->distinct()->pluck('album')
                ->sortBy(fn ($name) => [$order[$name] ?? 0, (string) $name])->values()
                ->map(fn ($name) => [
                    'name' => (string) $name,
                    'url' => '/'.$blog->slug.'/album?album='.rawurlencode((string) $name),
                    'visibility' => $settings[$name] ?? 'public',
                ])
                ->all(),
            'photos' => $this->albumPhotos($blog, $viewer, $active),
        ];
    }

    public function photoPageData(Blog $blog, MediaAsset $photo, ?User $viewer, Request $request): array
    {
        $base = $this->guestbookPageData($blog, $viewer, $request);
        unset($base['guestbookEntries']);
        $me = (int) $viewer?->getKey();
        $blocks = app(\App\Modules\Friends\Services\BlockService::class);
        $hidden = $viewer ? $blocks->hiddenIds($viewer) : [];
        $album = fn () => $this->visiblePhotos($blog, $viewer)->where('album', $photo->album);
        $next = $album()->where('id', '<', $photo->getKey())->max('id');
        $prev = $album()->where('id', '>', $photo->getKey())->min('id');
        $url = fn ($id) => $id ? '/'.$blog->slug.'/album/'.$id : '';

        return [
            ...$base,
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'pageContext' => 'album',
            'photo' => [
                'id' => (int) $photo->getKey(),
                'url' => $photo->url(),
                'caption' => (string) $photo->caption,
                'album' => (string) $photo->album,
                'album_url' => '/'.$blog->slug.'/album?album='.rawurlencode((string) $photo->album),
                'prev_url' => $url($prev),
                'next_url' => $url($next),
            ],
            'photoComments' => $photo->comments()->with('user')->get()
                ->reject(fn ($c) => in_array((int) $c->user_id, $hidden, true))
                ->map(fn ($c) => [
                    'id' => (int) $c->getKey(),
                    'content' => (string) $c->content,
                    'content_html' => \App\Support\Emoticons::text($c->content),
                    'name' => (string) $c->user?->effectiveDisplayName(),
                    'url' => '/'.$c->user?->username,
                    'avatar' => (string) $c->user?->smallAvatarUrl(),
                    'time_label' => SiteSettings::date($c->created_at, true),
                    'can_delete' => $me !== 0 && ($me === (int) $c->user_id || $me === (int) $blog->user_id),
                ])->values()->all(),
            'canComment' => $viewer !== null && ! $blocks->between($me, (int) $blog->user_id),
        ];
    }

    public function profileSubPageData(Blog $blog, ?User $viewer, Request $request): array
    {
        $base = $this->portalHomeData($blog, $viewer, $request);
        $base['pageContext'] = 'profile';
        $owner = $blog->user;
        $me = (int) $viewer?->getKey();
        $isOwner = $me === (int) $owner->getKey();
        $hidden = $viewer ? app(\App\Modules\Friends\Services\BlockService::class)->hiddenIds($viewer) : [];
        // Lời chưa duyệt chỉ chủ hồ sơ và người viết thấy.
        $base['testimonials'] = Testimonial::query()->with('author')->where('subject_id', $owner->getKey())
            ->whereNotIn('author_id', $hidden)
            ->when(! $isOwner, fn ($q) => $q->where(fn ($w) => $w->whereNotNull('approved_at')->orWhere('author_id', $me)))
            ->latest('id')->limit(50)->get()
            ->map(fn (Testimonial $t) => [
                'id' => (int) $t->getKey(),
                'content' => (string) $t->content,
                'content_html' => \App\Support\Emoticons::text($t->content),
                'pending' => $t->approved_at === null,
                'name' => $t->author->effectiveDisplayName(),
                'url' => '/'.$t->author->username,
                'avatar' => $t->author->smallAvatarUrl(),
                'can_approve' => $isOwner && $t->approved_at === null,
                'can_delete' => $isOwner || $me === (int) $t->author_id,
            ])->values()->all();
        $base['canWriteTestimonial'] = ($base['relationship']['status'] ?? '') === 'accepted';
        $base['reviews'] = Review::query()->with('user')->where('user_id', $owner->getKey())->latest('id')->limit(5)->get()
            ->map(fn (Review $r) => $r->toCard())->values()->all();
        $base['reviewsUrl'] = '/danh-gia?cua='.$owner->username;

        return $base;
    }

    public function blogStudioData(User $user): array
    {
        $blog = $this->ensureBlogForUser($user);
        $theme = $blog->activeTheme;
        $tokens = array_merge(
            $this->defaultTokensForTheme((string) ($theme?->base_preset_id ?? $user->effectiveTheme())),
            is_array($theme?->design_tokens) ? $theme->design_tokens : []
        );
        $summary = $this->effectiveBlogSummary($blog, $user);

        $presets = [];
        foreach (config('yahoo360.portal_layouts', []) as $k => $meta) {
            $presets[] = ['key' => $k, 'label' => $meta['label']];
        }

        $fonts = [];
        foreach (config('yahoo360.blog_fonts', []) as $k => $label) {
            $fonts[] = ['key' => $k, 'label' => $label];
        }

        $patterns = [];
        foreach (config('yahoo360.blog_bg_patterns', []) as $k => $label) {
            $patterns[] = ['key' => $k, 'label' => $label];
        }

        $cursors = [];
        foreach (config('yahoo360.cursors', []) as $k => $meta) {
            $cursors[] = ['key' => $k, 'label' => $meta['label']];
        }

        $allThemes = [];
        foreach (config('yahoo360.themes', []) as $key => $meta) {
            $allThemes[] = [
                'key' => $key,
                'label' => $meta['label'],
                'plus' => (bool) ($meta['plus'] ?? false),
                'tokens' => $meta['tokens'] ?? [],
            ];
        }

        $modules = $blog->modules()->orderBy('id')->get()->map(function (BlogModule $m) {
            return [
                'id' => (int) $m->getKey(),
                'module_key' => $m->module_key,
                'module_type' => $m->module_type,
                'title' => $m->title,
                'hide_title' => (bool) $m->hide_title,
                'is_visible' => (bool) $m->is_visible,
                'is_custom' => $m->module_type === 'custom_rich',
                'content_text' => $this->blocks->toMarkdown(is_array($m->config['document'] ?? null) ? $m->config['document'] : []),
                'banner_image_url' => (string) ($m->config['image_url'] ?? ''),
                'banner_link' => (string) ($m->config['link_url'] ?? ''),
            ];
        })->values()->all();

        $folders = $blog->folders()->get()->map(fn (Folder $f) => [
            'id' => (int) $f->getKey(),
            'name' => (string) $f->name,
            'slug' => (string) $f->slug,
            'description' => (string) ($f->description ?? ''),
        ])->values()->all();

        $audio = $this->normalizedAudio($blog);
        $customCount = $blog->modules()->where('module_type', 'custom_rich')->count();

        return [
            'pageTheme' => $user->effectiveTheme(),
            'authUser' => $user->toSummaryArray(),
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'cssWarnings' => (array) session('y360_css_warnings', []),
            'blogSettings' => [
                'blog_slug' => (string) old('blog_slug', $blog->slug),
                'blog_title' => (string) old('blog_title', $summary['blog_title_raw']),
                'blog_description' => (string) old('blog_description', $summary['blog_description_raw']),
                'blog_signature' => (string) old('blog_signature', $summary['blog_signature']),
                'theme' => (string) old('theme', $user->effectiveTheme()),
                'blog_layout' => (string) old('blog_layout', $summary['blog_layout']),
                'layout_preset' => (string) old('layout_preset', $blog->layout_preset),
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
            'blogId' => (int) $blog->getKey(),
            'designTokens' => [...$tokens, 'blur_px' => (int) ($tokens['module_backdrop_blur'] ?? 0)],
            'rawCustomCss' => (string) old('raw_custom_css', (string) ($theme?->raw_custom_css ?? '')),
            'sanitizedCssPreview' => (string) ($theme?->sanitized_css ?? ''),
            'audioConfig' => $audio,
            'portalModules' => $modules,
            'customModuleCount' => $customCount,
            'maxCustomModules' => (int) config('yahoo360.max_custom_modules', 10),
            'folders' => $folders,
            'portalLayouts' => $presets,
            'themes' => $allThemes,
            'layouts' => array_map(fn ($k, $l) => ['key' => $k, 'label' => $l], array_keys(config('yahoo360.blog_layouts', [])), config('yahoo360.blog_layouts', [])),
            'fonts' => $fonts,
            'patterns' => $patterns,
            'cursors' => $cursors,
            'perPageOptions' => config('yahoo360.posts_per_page_options', [5, 10, 15, 20]),
        ];
    }

    /**
     * Đồng bộ cập nhật từ /cai-dat-blog (giữ tương thích 100% với form & test cũ).
     */
    public function syncFromLegacyBlogSettings(User $user, array $data): Blog
    {
        $blog = $this->ensureBlogForUser($user);
        $preset = $this->layoutSchema->resolvePreset(
            (string) ($data['layout_preset'] ?? $data['blog_layout'] ?? $blog->layout_preset)
        );

        $validKeys = $blog->modules()->pluck('module_key')->all();
        $schema = $this->layoutSchema->switchPreset(
            is_array($blog->layout_schema) ? $blog->layout_schema : [],
            $preset,
            $validKeys
        );

        $newSlug = $blog->slug;
        if (! empty($data['blog_slug'])) {
            $newSlug = $this->validateAndNormalizeSlug($blog, $user, (string) $data['blog_slug']);
        }

        $updatePayload = [
            'slug' => $newSlug,
            'title' => $user->effectiveBlogTitle(),
            'subtitle' => $user->effectiveBlogDescription(),
            'layout_preset' => $preset,
            'layout_schema' => $schema,
            'profile_meta' => [
                'signature' => (string) ($user->blog_signature ?? ''),
                'posts_per_page' => (int) ($user->posts_per_page ?: 10),
                'default_visibility' => (string) ($user->default_visibility ?: 'public'),
                'default_allow_comments' => (bool) ($user->default_allow_comments ?? true),
            ],
        ];

        if (array_key_exists('music_url', $data) || array_key_exists('music_title', $data)) {
            $updatePayload['audio_config'] = $this->audio->inferFromLegacy(
                trim((string) ($data['music_title'] ?? '')),
                trim((string) ($data['music_url'] ?? ''))
            );
        }

        $blog->update($updatePayload);

        // Sync visibility flags on standard modules
        $toggleMap = [
            'blast' => (bool) ($data['show_blast'] ?? false),
            'about_blog' => (bool) ($data['show_about'] ?? false),
            'friends' => (bool) ($data['show_friends'] ?? false),
            'visitors' => (bool) ($data['show_visitors'] ?? false),
            'lists' => (bool) ($data['show_lists'] ?? false),
            'tags' => (bool) ($data['show_tags'] ?? false),
        ];
        $hasToggles = array_intersect_key($data, array_flip(['show_blast', 'show_about', 'show_friends', 'show_visitors', 'show_lists', 'show_tags'])) !== [];
        foreach ($hasToggles ? $toggleMap : [] as $type => $visible) {
            BlogModule::query()
                ->where('blog_id', $blog->getKey())
                ->where('module_type', $type)
                ->update(['is_visible' => $visible]);
        }

        // Sync custom_1 module if show_custom_box is enabled
        $showCustom = (bool) ($data['show_custom_box'] ?? false);
        $customContent = trim((string) ($data['custom_box_content'] ?? ''));
        $customTitle = trim((string) ($data['custom_box_title'] ?? 'Góc chủ nhà')) ?: 'Góc chủ nhà';
        $customMod = $blog->modules()->where('module_key', 'custom_1')->first();

        $hasCustomBox = array_key_exists('show_custom_box', $data) || array_key_exists('custom_box_content', $data);

        if ($hasCustomBox && ($showCustom || $customMod)) {
            $doc = $this->blocks->fromLegacyText($customContent);
            if ($customMod) {
                $customMod->update([
                    'title' => $customTitle,
                    'is_visible' => $showCustom && $customContent !== '',
                    'config' => [
                        'document' => $doc,
                        'rendered_html' => $this->blocks->renderToSafeHtml($doc),
                    ],
                ]);
            } elseif ($customContent !== '') {
                BlogModule::query()->create([
                    'blog_id' => $blog->getKey(),
                    'module_key' => 'custom_1',
                    'module_type' => 'custom_rich',
                    'title' => $customTitle,
                    'hide_title' => false,
                    'is_visible' => true,
                    'config' => [
                        'document' => $doc,
                        'rendered_html' => $this->blocks->renderToSafeHtml($doc),
                    ],
                ]);
                $schema['zones']['col_right'][] = 'custom_1';
                $blog->update([
                    'layout_schema' => $this->layoutSchema->normalizeSchema(
                        $schema,
                        $preset,
                        $blog->modules()->pluck('module_key')->all()
                    ),
                ]);
            }
        }

        // Sync theme tokens preset
        if ($blog->activeTheme) {
            // Đổi theme nền thì lấy bảng màu mới; giữ nguyên theme thì giữ màu đã chỉnh.
            $themeChanged = $blog->activeTheme->base_preset_id !== $user->effectiveTheme();
            $tokens = array_merge(
                $this->defaultTokensForTheme($user->effectiveTheme()),
                ! $themeChanged && is_array($blog->activeTheme->design_tokens) ? $blog->activeTheme->design_tokens : [],
                [
                    'blog_font' => (string) ($user->blog_font ?: 'tahoma'),
                    'blog_bg_pattern' => (string) ($user->blog_bg_pattern ?: 'none'),
                ]
            );
            $blog->activeTheme->update([
                'base_preset_id' => $user->effectiveTheme(),
                'design_tokens' => $tokens,
            ]);
        }

        $this->invalidateBlogCache($blog);

        return $blog->fresh();
    }

    public function saveLayout(Blog $blog, string $preset, ?array $zones = null, array $moduleSettings = []): Blog
    {
        $resolvedPreset = $this->layoutSchema->resolvePreset($preset);
        $validKeys = $blog->modules()->pluck('module_key')->all();

        $currentSchema = is_array($blog->layout_schema) ? $blog->layout_schema : $this->layoutSchema->defaultSchema($resolvedPreset, $validKeys);
        if (is_array($zones)) {
            $currentSchema['zones'] = $zones;
        }

        $normalized = $this->layoutSchema->switchPreset($currentSchema, $resolvedPreset, $validKeys);

        foreach ($moduleSettings as $key => $cfg) {
            if (! is_array($cfg)) {
                continue;
            }
            $mod = $blog->modules()->where('module_key', (string) $key)->first();
            if ($mod) {
                $mod->update([
                    'hide_title' => array_key_exists('hide_title', $cfg) ? (bool) $cfg['hide_title'] : $mod->hide_title,
                    'is_visible' => array_key_exists('is_visible', $cfg) ? (bool) $cfg['is_visible'] : $mod->is_visible,
                    'title' => ! empty($cfg['title']) ? mb_substr(trim((string) $cfg['title']), 0, 80) : $mod->title,
                ]);
            }
        }

        $blog->update([
            'layout_preset' => $resolvedPreset,
            'layout_schema' => $normalized,
        ]);

        // Keep legacy user column synced
        $blog->user->forceFill([
            'blog_layout' => $this->layoutSchema->legacyLayoutKey($resolvedPreset),
        ])->save();

        LayoutRevision::query()->create([
            'blog_id' => $blog->getKey(),
            'layout_preset' => $resolvedPreset,
            'layout_schema' => $normalized,
            'created_at' => now(),
        ]);

        // Keep max 20 recent revisions
        $keepIds = $blog->layoutRevisions()->limit(20)->pluck('id')->all();
        if ($keepIds !== []) {
            LayoutRevision::query()
                ->where('blog_id', $blog->getKey())
                ->whereNotIn('id', $keepIds)
                ->delete();
        }

        $this->invalidateBlogCache($blog);

        return $blog->fresh();
    }

    public function undoLayout(Blog $blog): bool
    {
        $revisions = $blog->layoutRevisions()->limit(2)->get();
        if ($revisions->count() < 2) {
            return false;
        }

        $latest = $revisions->first();
        $previous = $revisions->last();
        $validKeys = $blog->modules()->pluck('module_key')->all();
        $normalized = $this->layoutSchema->normalizeSchema(
            is_array($previous->layout_schema) ? $previous->layout_schema : [],
            (string) $previous->layout_preset,
            $validKeys
        );

        $latest->delete();
        $blog->update([
            'layout_preset' => $previous->layout_preset,
            'layout_schema' => $normalized,
        ]);

        $blog->user->forceFill([
            'blog_layout' => $this->layoutSchema->legacyLayoutKey((string) $previous->layout_preset),
        ])->save();

        $this->invalidateBlogCache($blog);

        return true;
    }

    /**
     * Lưu Visual Theme + Design Tokens (Tầng 1) + Custom CSS qua AST Sanitizer (Tầng 2).
     *
     * @return array{blog: Blog, warnings: string[]}
     */
    public function saveThemeAndCss(Blog $blog, array $data, ?UploadedFile $bgImage = null, ?UploadedFile $cursorImage = null): array
    {
        $user = $blog->user->fresh() ?? $blog->user;
        $isPlus = array_key_exists('is_plus', $data) ? (bool) $data['is_plus'] : (bool) $user->is_plus;

        $themes = config('yahoo360.themes', []);
        $baseTheme = (string) ($data['base_preset_id'] ?? $user->effectiveTheme());
        if (! isset($themes[$baseTheme]) || (($themes[$baseTheme]['plus'] ?? false) && ! $isPlus)) {
            $baseTheme = 'classic';
        }

        $theme = $blog->activeTheme ?? BlogTheme::query()->create([
            'blog_id' => $blog->getKey(),
            'base_preset_id' => $baseTheme,
        ]);

        $existingTokens = is_array($theme->design_tokens) ? $theme->design_tokens : [];
        $presetDefaults = $this->defaultTokensForTheme($baseTheme);

        // Nếu đổi theme nền và không gửi token màu riêng thì áp dụng bộ token của theme mới
        $resetColors = ! empty($data['apply_preset_tokens']) || $theme->base_preset_id !== $baseTheme;
        $tokens = $resetColors ? $presetDefaults : array_merge($presetDefaults, $existingTokens);

        foreach ([
            'blog_bg_color',
            'module_surface_bg',
            'module_title_color',
            'module_title_text_color',
            'blog_text_color',
            'blog_link_color',
            'blog_border_color',
        ] as $colorKey) {
            // Khi đổi theme, ô màu chưa sửa vẫn mang màu theme cũ: bỏ qua, chỉ nhận màu người dùng đổi.
            $untouched = $resetColors && strcasecmp((string) ($data[$colorKey] ?? ''), (string) ($existingTokens[$colorKey] ?? '')) === 0;
            if (! $untouched && ! empty($data[$colorKey])) {
                $tokens[$colorKey] = $this->sanitizeCssValue((string) $data[$colorKey], (string) ($presetDefaults[$colorKey] ?? '#ffffff'));
            }
        }

        if (isset($data['module_backdrop_blur'])) {
            $blurPx = max(0, min(20, (int) $data['module_backdrop_blur']));
            $tokens['module_backdrop_blur'] = $blurPx.'px';
        }
        if (isset($data['module_opacity']) && is_numeric($data['module_opacity'])) {
            $tokens['module_opacity'] = round(max(0.35, min(1.0, (float) $data['module_opacity'])), 2);
        }
        if (! empty($data['blog_bg_attachment'])) {
            $tokens['blog_bg_attachment'] = $data['blog_bg_attachment'] === 'fixed' ? 'fixed' : 'scroll';
        }
        if (! empty($data['blog_font']) && array_key_exists((string) $data['blog_font'], config('yahoo360.blog_fonts', []))) {
            $tokens['blog_font'] = (string) $data['blog_font'];
        }
        if (! empty($data['blog_bg_pattern']) && array_key_exists((string) $data['blog_bg_pattern'], config('yahoo360.blog_bg_patterns', []))) {
            $tokens['blog_bg_pattern'] = (string) $data['blog_bg_pattern'];
        }
        if (! empty($data['blog_cursor'])) {
            $c = (string) $data['blog_cursor'];
            if ($c === 'custom' || array_key_exists($c, config('yahoo360.cursors', []))) {
                $tokens['blog_cursor'] = $c;
            }
        }
        if (! empty($data['remove_bg_image'])) {
            unset($tokens['blog_bg_image']);
        }
        if ($bgImage !== null) {
            $asset = $this->media->storeUploadedMedia($user, $blog, $bgImage, 'background');
            $tokens['blog_bg_image'] = $asset->url();
        }
        if ($cursorImage !== null) {
            $asset = $this->media->storeUploadedMedia($user, $blog, $cursorImage, 'cursor');
            $tokens['custom_cursor_url'] = $asset->url();
            $tokens['blog_cursor'] = 'custom';
        }

        $rawCss = array_key_exists('raw_custom_css', $data)
            ? (string) ($data['raw_custom_css'] ?? '')
            : (string) ($theme->raw_custom_css ?? '');

        $sanitized = $this->cssSanitizer->sanitize($rawCss, (int) $blog->getKey());

        $theme->update([
            'base_preset_id' => $baseTheme,
            'design_tokens' => $tokens,
            'raw_custom_css' => $rawCss,
            'sanitized_css' => $sanitized['css'],
            'css_hash' => $sanitized['hash'],
        ]);

        $blog->forceFill(['active_theme_id' => $theme->getKey()])->save();

        $user->forceFill([
            'is_plus' => $isPlus,
            'theme' => $baseTheme,
            'blog_font' => (string) ($tokens['blog_font'] ?? $user->blog_font ?? 'tahoma'),
            'blog_bg_pattern' => (string) ($tokens['blog_bg_pattern'] ?? $user->blog_bg_pattern ?? 'none'),
        ])->save();

        $this->invalidateBlogCache($blog);

        return ['blog' => $blog->fresh(['activeTheme', 'user']), 'warnings' => $sanitized['warnings']];
    }

    public function addCustomModule(Blog $blog, string $title, string $contentText = '', bool $hideTitle = false, string $zone = 'col_right'): BlogModule
    {
        $max = (int) config('yahoo360.max_custom_modules', 10);
        $currentCount = $blog->modules()->where('module_type', 'custom_rich')->count();
        if ($currentCount >= $max) {
            throw ValidationException::withMessages([
                'custom_module' => [trans('y360.portal.custom_module_limit', ['max' => $max])],
            ]);
        }

        $idx = $currentCount + 1;
        do {
            $key = 'custom_'.$idx;
            $idx++;
        } while ($blog->modules()->where('module_key', $key)->exists());

        $doc = $this->blocks->fromLegacyText($contentText);
        $mod = BlogModule::query()->create([
            'blog_id' => $blog->getKey(),
            'module_key' => $key,
            'module_type' => 'custom_rich',
            'title' => mb_substr(trim($title) ?: 'Module Tự Thiết Kế', 0, 80),
            'hide_title' => $hideTitle,
            'is_visible' => true,
            'config' => [
                'document' => $doc,
                'rendered_html' => $this->blocks->renderToSafeHtml($doc),
            ],
        ]);

        $allowedZones = ['top', 'col_left', 'col_main', 'col_right', 'bottom'];
        $targetZone = in_array($zone, $allowedZones, true) ? $zone : 'col_right';
        $schema = is_array($blog->layout_schema) ? $blog->layout_schema : $this->layoutSchema->defaultSchema((string) $blog->layout_preset);
        $schema['zones'][$targetZone][] = $key;
        $blog->update([
            'layout_schema' => $this->layoutSchema->normalizeSchema(
                $schema,
                (string) $blog->layout_preset,
                $blog->modules()->pluck('module_key')->all()
            ),
        ]);

        $this->invalidateBlogCache($blog);

        return $mod;
    }

    public function updateModule(Blog $blog, BlogModule $module, array $data, ?UploadedFile $bannerImage = null): BlogModule
    {
        $config = is_array($module->config) ? $module->config : [];

        if (isset($data['content_blocks'])) {
            $doc = $this->blocks->normalizeDocument($data['content_blocks']);
            $config['document'] = $doc;
            $config['rendered_html'] = $this->blocks->renderToSafeHtml($doc);
        } elseif (array_key_exists('content_text', $data)) {
            $doc = $this->blocks->fromLegacyText((string) ($data['content_text'] ?? ''));
            $config['document'] = $doc;
            $config['rendered_html'] = $this->blocks->renderToSafeHtml($doc);
        }

        if ($bannerImage !== null) {
            $asset = $this->media->storeUploadedMedia($blog->user, $blog, $bannerImage, 'banner');
            $config['image_url'] = $asset->url();
            $config['width'] = $asset->width;
            $config['height'] = $asset->height;
        }
        if (array_key_exists('link_url', $data)) {
            $link = trim((string) $data['link_url']);
            $config['link_url'] = preg_match('/^https?:\/\//i', $link) ? $link : '';
        }

        $module->update([
            'title' => array_key_exists('title', $data) && trim((string) $data['title']) !== ''
                ? mb_substr(trim((string) $data['title']), 0, 80)
                : $module->title,
            'hide_title' => array_key_exists('hide_title', $data) ? (bool) $data['hide_title'] : $module->hide_title,
            'is_visible' => array_key_exists('is_visible', $data) ? (bool) $data['is_visible'] : $module->is_visible,
            'config' => $config,
        ]);

        $this->invalidateBlogCache($blog);

        return $module->fresh();
    }

    public function deleteCustomModule(Blog $blog, BlogModule $module): void
    {
        if ($module->module_type !== 'custom_rich') {
            throw ValidationException::withMessages(['module' => ['Chỉ có thể xóa các module tự thiết kế.']]);
        }

        $key = $module->module_key;
        $module->delete();

        $schema = is_array($blog->layout_schema) ? $blog->layout_schema : [];
        foreach (['top', 'col_left', 'col_main', 'col_right', 'bottom'] as $zone) {
            if (isset($schema['zones'][$zone]) && is_array($schema['zones'][$zone])) {
                $schema['zones'][$zone] = array_values(array_filter(
                    $schema['zones'][$zone],
                    fn ($item) => $item !== $key
                ));
            }
        }
        $blog->update([
            'layout_schema' => $this->layoutSchema->normalizeSchema(
                $schema,
                (string) $blog->layout_preset,
                $blog->modules()->pluck('module_key')->all()
            ),
        ]);

        $this->invalidateBlogCache($blog);
    }

    public function createFolder(Blog $blog, string $name, ?string $description = null): Folder
    {
        $name = mb_substr(trim($name), 0, 80);
        if ($name === '') {
            throw ValidationException::withMessages(['folder_name' => ['Tên thư mục không được để trống.']]);
        }

        $baseSlug = Str::slug($name) ?: 'thu-muc';
        $slug = substr($baseSlug, 0, 80);
        $i = 2;
        while ($blog->folders()->where('slug', $slug)->exists()) {
            $slug = substr($baseSlug, 0, 72).'-'.$i;
            $i++;
        }

        /** @var Folder $folder */
        $folder = Folder::query()->create([
            'blog_id' => $blog->getKey(),
            'name' => $name,
            'slug' => $slug,
            'description' => $description !== null ? mb_substr(trim($description), 0, 255) : null,
            'sort_order' => $blog->folders()->count() + 1,
        ]);

        $this->invalidateBlogCache($blog);

        return $folder;
    }

    public function saveAudioConfig(Blog $blog, array $data, ?UploadedFile $audioFile = null): array
    {
        $payload = [
            'enabled' => (bool) ($data['audio_enabled'] ?? false),
            'provider' => (string) ($data['audio_provider'] ?? 'none'),
            'title' => (string) ($data['audio_title'] ?? ''),
            'artist' => (string) ($data['audio_artist'] ?? ''),
            'url' => (string) ($data['audio_url'] ?? ''),
            'autoplay_opt_in' => (bool) ($data['audio_autoplay_opt_in'] ?? false),
        ];

        if ($audioFile !== null) {
            $asset = $this->media->storeUploadedMedia($blog->user, $blog, $audioFile, 'audio');
            $payload['enabled'] = true;
            $payload['provider'] = 'upload';
            $payload['url'] = $asset->url();
            if ($payload['title'] === '') {
                $payload['title'] = pathinfo($asset->original_name, PATHINFO_FILENAME) ?: 'Nhạc nền tải lên';
            }
        }

        $normalized = $this->audio->normalizeAndValidate($payload);
        $blog->update(['audio_config' => $normalized]);
        $this->invalidateBlogCache($blog);

        return $normalized;
    }

    public function defaultTokensForTheme(string $themeKey, array $overrides = []): array
    {
        $themes = config('yahoo360.themes', []);
        $base = (array) ($themes[$themeKey]['tokens'] ?? $themes['classic']['tokens'] ?? []);

        return array_merge([
            'blog_bg_color' => '#eef2f9',
            'module_surface_bg' => 'rgba(255, 255, 255, 0.96)',
            'module_backdrop_blur' => '0px',
            'module_title_color' => '#dde6f5',
            'module_title_text_color' => '#1e3a8a',
            'blog_text_color' => '#1f2937',
            'blog_link_color' => '#1d4ed8',
            'blog_border_color' => '#b9c9e4',
            'blog_font' => 'tahoma',
            'blog_bg_pattern' => 'none',
            'blog_bg_attachment' => 'scroll',
            'blog_cursor' => 'auto',
        ], $base, $overrides);
    }

    private function validateAndNormalizeSlug(Blog $blog, User $user, string $rawSlug): string
    {
        $slug = strtolower(trim($rawSlug));
        if (! preg_match('/^[a-z0-9][a-z0-9_.-]{1,28}[a-z0-9]$/', $slug)) {
            throw ValidationException::withMessages([
                'blog_slug' => ['Đường dẫn blog phải dài 3–30 ký tự (chữ thường, số, ., _, -).'],
            ]);
        }

        if (in_array($slug, config('yahoo360.reserved_usernames', []), true)) {
            throw ValidationException::withMessages(['blog_slug' => ['Đường dẫn này được hệ thống bảo lưu.']]);
        }

        $slugConflict = Blog::query()
            ->where('slug', $slug)
            ->where('id', '!=', $blog->getKey())
            ->exists();
        $userConflict = User::query()
            ->where('username', $slug)
            ->where('id', '!=', $user->getKey())
            ->exists();

        if ($slugConflict || $userConflict) {
            throw ValidationException::withMessages(['blog_slug' => ['Đường dẫn blog này đã có người sử dụng.']]);
        }

        return $slug;
    }

    private function effectiveBlogSummary(Blog $blog, User $owner): array
    {
        $summary = $owner->blogSettingsSummary();
        $summary['blog_slug'] = (string) $blog->slug;
        $summary['blog_title'] = (string) ($blog->title ?: $summary['blog_title']);
        $summary['blog_description'] = (string) ($blog->subtitle ?? $summary['blog_description']);
        $summary['layout_preset'] = (string) $blog->layout_preset;
        $summary['blog_layout'] = $this->layoutSchema->legacyLayoutKey((string) $blog->layout_preset);

        $theme = $blog->activeTheme;
        if ($theme && is_array($theme->design_tokens)) {
            if (! empty($theme->design_tokens['blog_font'])) {
                $summary['blog_font'] = (string) $theme->design_tokens['blog_font'];
            }
            if (! empty($theme->design_tokens['blog_bg_pattern'])) {
                $summary['blog_bg_pattern'] = (string) $theme->design_tokens['blog_bg_pattern'];
            }
        }

        return $summary;
    }

    private function normalizedAudio(Blog $blog): array
    {
        $cfg = is_array($blog->audio_config) ? $blog->audio_config : [];
        if ($cfg === [] || empty($cfg['provider'])) {
            return $this->audio->emptyConfig();
        }

        return [
            ...$this->audio->emptyConfig(),
            ...$cfg,
        ];
    }

    private function foldersWithCounts(Blog $blog, ?User $viewer): array
    {
        $folders = $blog->folders()->get();
        $counts = Post::query()
            ->where('user_id', $blog->user_id)
            ->whereNotNull('folder_id')
            ->visibleTo($viewer)
            ->selectRaw('folder_id, COUNT(*) as total')
            ->groupBy('folder_id')
            ->pluck('total', 'folder_id');

        return $folders->map(fn (Folder $f) => [
            'id' => (int) $f->getKey(),
            'name' => (string) $f->name,
            'slug' => (string) $f->slug,
            'description' => (string) ($f->description ?? ''),
            'count' => (int) ($counts[$f->getKey()] ?? 0),
            'url' => '/'.$blog->slug.'/blog?folder='.$f->slug,
        ])->values()->all();
    }

    private function buildCalendar(Blog $blog, ?User $viewer): array
    {
        $now = now();
        $start = $now->copy()->startOfMonth();
        $end = $now->copy()->endOfMonth();

        $daysWithPosts = Post::query()
            ->where('user_id', $blog->user_id)
            ->visibleTo($viewer)
            ->whereBetween('published_at', [$start, $end])
            ->get(['published_at'])
            ->map(fn (Post $p) => (int) $p->published_at?->format('j'))
            ->unique()
            ->values()
            ->all();

        // Lưới lịch bắt đầu từ Chủ nhật như bản gốc.
        $cells = [];
        for ($i = -$start->dayOfWeek + 1; $i <= $end->day; $i++) {
            $cells[] = ['key' => 'c'.$i, 'day' => $i > 0 ? (string) $i : '', 'has' => in_array($i, $daysWithPosts, true)];
        }

        return [
            'month_label' => 'Tháng '.$now->format('m/Y'),
            'month_param' => $now->format('Y-m'),
            'days_in_month' => (int) $now->daysInMonth,
            'start_weekday' => (int) $start->dayOfWeekIso, // 1=Mon..7=Sun
            'today' => (int) $now->day,
            'active_days' => $daysWithPosts,
            'cells' => $cells,
        ];
    }

    private function recentCommentsOnAuthor(User $owner, ?User $viewer, int $limit = 5): array
    {
        $visiblePostIds = Post::query()
            ->where('user_id', $owner->getKey())
            ->visibleTo($viewer)
            ->pluck('id');

        if ($visiblePostIds->isEmpty()) {
            return [];
        }

        return Comment::query()
            ->whereIn('post_id', $visiblePostIds)
            ->with(['user', 'post.user'])
            ->latest('id')
            ->limit($limit)
            ->get()
            ->map(fn (Comment $c) => [
                'id' => (int) $c->getKey(),
                'author_name' => $c->user?->effectiveDisplayName() ?? '',
                'author_url' => $c->user ? '/'.$c->user->username : '/',
                'excerpt_html' => \App\Support\Emoticons::text(Str::limit((string) $c->content, 70)),
                'post_title' => (string) ($c->post?->title ?? ''),
                'post_url' => $c->post ? $c->post->url() : '/'.$owner->username.'/blog',
                'created_label' => $c->created_at?->diffForHumans() ?? '',
            ])
            ->values()
            ->all();
    }

    private function guestbookSummaries(Blog $blog, ?User $viewer, int $limit = 10): array
    {
        $isOwner = $viewer !== null && (int) $viewer->getKey() === (int) $blog->user_id;

        return $blog->guestbookEntries()
            ->with('author')
            ->when(! $isOwner, function ($q) use ($viewer) {
                $q->where(function ($inner) use ($viewer) {
                    $inner->where('is_private', false);
                    if ($viewer) {
                        $inner->orWhere('author_id', $viewer->getKey());
                    }
                });
            })
            ->latest('id')
            ->limit($limit)
            ->get()
            ->map(fn (GuestbookEntry $entry) => [
                'id' => (int) $entry->getKey(),
                'content' => (string) $entry->content,
                'content_html' => \App\Support\Emoticons::text($entry->content),
                'is_private' => (bool) $entry->is_private,
                'author_name' => $entry->author?->effectiveDisplayName() ?? '',
                'author_username' => (string) ($entry->author?->username ?? ''),
                'author_avatar' => $entry->author?->smallAvatarUrl() ?? '/static/saola/brand/default-avatar-small.svg',
                'author_url' => $entry->author ? '/'.$entry->author->username : '/',
                'created_label' => SiteSettings::date($entry->created_at, true),
                'can_delete' => $isOwner || ($viewer !== null && (int) $viewer->getKey() === (int) $entry->author_id),
            ])
            ->values()
            ->all();
    }

    private function favoriteBlogSummaries(Blog $blog): array
    {
        return $blog->favorites()
            ->with('targetBlog.user')
            ->limit(12)
            ->get()
            ->filter(fn (FavoriteBlog $f) => $f->targetBlog !== null)
            ->map(fn (FavoriteBlog $f) => [
                'id' => (int) $f->getKey(),
                'slug' => (string) $f->targetBlog->slug,
                'title' => (string) $f->targetBlog->title,
                'owner_name' => $f->targetBlog->user?->effectiveDisplayName() ?? $f->targetBlog->slug,
                'avatar_url' => $f->targetBlog->user?->avatarUrl() ?? '/static/saola/brand/default-avatar.svg',
                'url' => '/'.$f->targetBlog->slug,
                'note' => (string) ($f->note ?? ''),
            ])
            ->values()
            ->all();
    }

    private function sanitizeCssValue(string $value, string $fallback): string
    {
        $value = trim($value);
        if (preg_match('/^#[0-9a-f]{3,8}$/i', $value)) {
            return $value;
        }
        if (preg_match('/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}(?:\s*,\s*(?:0?\.\d+|1(?:\.0+)?|0))?\s*\)$/i', $value)) {
            return $value;
        }

        return $fallback;
    }
}
