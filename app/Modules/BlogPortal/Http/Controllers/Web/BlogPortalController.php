<?php

namespace App\Modules\BlogPortal\Http\Controllers\Web;

use App\Support\Images;
use App\Http\Controllers\WebController;
use App\Modules\BlogPortal\Models\BlogReport;
use App\Modules\BlogPortal\Models\FavoriteBlog;
use App\Modules\BlogPortal\Models\Folder;
use App\Modules\BlogPortal\Models\GuestbookEntry;
use App\Modules\Blog\Models\Post;
use App\Modules\BlogPortal\Models\MediaAsset;
use App\Modules\BlogPortal\Models\MediaComment;
use App\Modules\BlogPortal\Services\AlbumAccess;
use App\Modules\BlogPortal\Services\AlbumManager;
use Illuminate\Validation\Rule;
use App\Modules\BlogPortal\Services\BlogExportService;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\BlogPortal\Services\MediaAssetService;
use App\Modules\BlogPortal\Services\ThemeGalleryService;
use App\Modules\BlogPortal\Models\Blog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class BlogPortalController extends WebController
{
    protected $module = 'blog-portal';

    public function __construct(
        private BlogPortalService $portal,
        private MediaAssetService $media,
        private BlogExportService $exporter,
        private ThemeGalleryService $gallery,
    ) {
        parent::__construct();
    }

    public function themeCss(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        if ($preview = $this->gallery->previewing($request)) {
            return response($this->portal->buildThemeCss($blog, $this->gallery->compile($preview, $blog)['css']), 200, [
                'Content-Type' => 'text/css; charset=UTF-8',
                'Cache-Control' => 'private, no-store',
            ]);
        }

        $css = $this->portal->buildThemeCss($blog);
        $etag = '"'.sha1($css).'"';

        if ($request->headers->get('If-None-Match') === $etag) {
            return response('', 304, [
                'ETag' => $etag,
                'Cache-Control' => $request->query('v') ? 'public, max-age=31536000, immutable' : 'public, max-age=300',
            ]);
        }

        return response($css, 200, [
            'Content-Type' => 'text/css; charset=UTF-8',
            'ETag' => $etag,
            'Cache-Control' => $request->query('v') ? 'public, max-age=31536000, immutable' : 'public, max-age=300',
        ]);
    }

    public function themeGallery(Request $request)
    {
        $viewer = $request->user();
        $mine = $viewer ? '/'.$this->portal->ensureBlogForUser($viewer)->slug : '';
        $sample = $this->portal->resolveBySlugOrUsername((string) config('yahoo360.sample_blog', 'demo'))
            ?? Blog::query()->orderBy('id')->first();
        $sampleUrl = $sample ? '/'.$sample->slug : $mine;

        return $this->responseModule([
            ...$this->pageShell($request),
            'hasBlog' => $mine !== '',
            'themes' => array_map(fn (array $t) => [
                ...$t,
                'bg' => $t['colors'][0] ?? '#ffffff',
                'bar' => $t['colors'][1] ?? '#dddddd',
                'link' => $t['colors'][2] ?? '#0000bb',
                'sample_url' => $sampleUrl !== '' ? $sampleUrl.'?'.ThemeGalleryService::query($t['slug']) : '',
                'mine_url' => $mine !== '' ? $mine.'?'.ThemeGalleryService::query($t['slug']) : '',
            ], $this->gallery->all()),
            'draftCss' => (string) $request->session()->get(ThemeGalleryService::SESSION_KEY, ''),
        ], 'gallery');
    }

    public function previewDraft(Request $request)
    {
        // Hộp thoại trên blog gửi ô "CSS tự tạo" với tên raw_custom_css.
        $request->mergeIfMissing(['css' => $request->input('raw_custom_css')]);
        $data = $request->validate(['css' => ['required', 'string', 'max:'.(int) config('yahoo360.max_custom_css_bytes', 32768)]]);
        $request->session()->put(ThemeGalleryService::SESSION_KEY, $data['css']);

        // `t` đổi mỗi lần để router phía client và trình duyệt không dùng lại trang xem thử cũ.
        return redirect('/'.$this->portal->ensureBlogForUser($request->user())->slug.'?'.ThemeGalleryService::query(ThemeGalleryService::DRAFT).'&t='.time());
    }

    public function cssGuide(Request $request)
    {
        return $this->responseModule([
            ...$this->pageShell($request),
            'guideHtml' => $this->guideHtml(),
        ], 'css-guide');
    }

    /** Tài liệu .md thành HTML, mỗi đoạn mã có nút Sao chép riêng. */
    private function guideHtml(): string
    {
        $html = Str::markdown((string) file_get_contents(resource_path('docs/huong-dan-css.md')), ['html_input' => 'strip', 'allow_unsafe_links' => false]);
        $n = 0;

        return (string) preg_replace_callback('~<pre><code( class="language-(\w+)")?>(.*?)</code></pre>~s', function (array $m) use (&$n): string {
            // Khối chữ minh họa cú pháp không cần nút; CSS và lời nhắn cho AI thì có.
            if (($m[2] ?? '') === 'text' && ! str_contains($m[3], 'Đọc tài liệu')) {
                return $m[0];
            }
            $id = 'doan-'.(++$n);

            return '<div class="y360-code-block"><button type="button" class="y360-btn y360-btn-secondary" data-copy="#'.$id.'">Sao chép</button>'
                .'<pre><code id="'.$id.'">'.$m[3].'</code></pre></div>';
        }, $html);
    }

    public function cssGuideDownload()
    {
        return response()->download(resource_path('docs/huong-dan-css.md'), 'huong-dan-css-blog.md', ['Content-Type' => 'text/markdown; charset=UTF-8']);
    }

    /** Dữ liệu khung trang chung cho các trang không gắn với một blog. */
    private function pageShell(Request $request): array
    {
        $viewer = $request->user();

        return [
            'pageTheme' => $viewer ? $viewer->effectiveTheme() : 'classic',
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
        ];
    }

    public function guestbook(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        return $this->responseModule(
            $this->portal->guestbookPageData($blog, $request->user(), $request),
            'guestbook'
        );
    }

    public function album(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        return $this->responseModule($this->portal->albumPageData($blog, $request->user(), $request), 'album');
    }

    public function photo(Request $request, string $username, int $id)
    {
        [$blog, $photo] = $this->visiblePhoto($request, $username, $id);

        return $this->responseModule($this->portal->photoPageData($blog, $photo, $request->user(), $request), 'photo');
    }

    public function storePhotoComment(Request $request, string $username, int $id)
    {
        [$blog, $photo] = $this->visiblePhoto($request, $username, $id);
        app(\App\Modules\Friends\Services\BlockService::class)->refuseIfBlocked($request->user(), (int) $blog->user_id);
        $data = $request->validate(['content' => ['required', 'string', 'max:600']]);
        $photo->comments()->create(['user_id' => $request->user()->getKey(), 'content' => trim($data['content'])]);
        $this->portal->invalidateBlogCache($blog);

        return redirect('/'.$blog->slug.'/album/'.$id)->with('status', 'Đã đăng bình luận ảnh.');
    }

    public function deletePhotoComment(Request $request, int $id)
    {
        $comment = MediaComment::query()->with('asset.blog')->findOrFail($id);
        $blog = $comment->asset->blog;
        $me = (int) $request->user()->getKey();
        abort_unless($me === (int) $comment->user_id || $me === (int) $blog?->user_id, 403);
        $comment->delete();
        $this->portal->invalidateBlogCache($blog);

        return redirect('/'.$blog->slug.'/album/'.$comment->media_asset_id)->with('status', 'Đã xóa bình luận ảnh.');
    }

    public function albumVisibility(Request $request, AlbumAccess $access)
    {
        $data = $request->validate([
            'album' => ['required', 'string', 'max:80'],
            'visibility' => ['required', Rule::in(Post::VISIBILITIES)],
        ]);
        $blog = $this->portal->ensureBlogForUser($request->user());
        abort_unless($this->portal->visiblePhotos($blog, $request->user())->where('album', $data['album'])->exists(), 404);
        $access->set($blog, $data['album'], $data['visibility']);
        $this->portal->invalidateBlogCache($blog);

        return redirect('/'.$blog->slug.'/album')->with('status', 'Đã đổi quyền xem album “'.$data['album'].'”.');
    }

    public function manageAlbums(Request $request, AlbumManager $albums)
    {
        $user = $request->user();
        $blog = $this->portal->ensureBlogForUser($user);

        return $this->responseModule([
            'pageTheme' => $user->effectiveTheme(),
            'authUser' => $user->toSummaryArray(),
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'albums' => $albums->all($blog),
            'categories' => config('yahoo360.album_categories', []),
            'albumUrl' => '/'.$blog->slug.'/album',
        ], 'album-manage');
    }

    public function createAlbum(Request $request, AlbumManager $albums)
    {
        $data = $request->validate($this->albumRules());
        $blog = $this->portal->ensureBlogForUser($request->user());
        $albums->create($blog, $data['name'], $data['category'] ?? null);

        return $this->albumsSaved($blog, 'Đã thêm album “'.$data['name'].'”.');
    }

    public function updateAlbum(Request $request, AlbumManager $albums)
    {
        $data = $request->validate($this->albumRules() + [
            'album' => ['required', 'string', 'max:80'],
            'position' => ['required', 'integer', 'between:0,999'],
            'visibility' => ['required', Rule::in(Post::VISIBILITIES)],
        ]);
        $blog = $this->portal->ensureBlogForUser($request->user());
        $albums->update($blog, $data['album'], $data['name'], [
            'category' => $data['category'] ?? null,
            'position' => (int) $data['position'],
            'visibility' => $data['visibility'],
        ]);

        return $this->albumsSaved($blog, 'Đã lưu album “'.$data['name'].'”.');
    }

    public function deleteAlbum(Request $request, AlbumManager $albums)
    {
        $data = $request->validate(['album' => ['required', 'string', 'max:80']]);
        $blog = $this->portal->ensureBlogForUser($request->user());
        $albums->delete($blog, $data['album']);

        return $this->albumsSaved($blog, 'Đã xóa album trống.');
    }

    private function albumRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'category' => ['nullable', Rule::in(config('yahoo360.album_categories', []))],
        ];
    }

    private function albumsSaved(Blog $blog, string $message)
    {
        $this->portal->invalidateBlogCache($blog);

        return redirect('/cai-dat-blog/quan-ly-album')->with('status', $message);
    }

    private function visiblePhoto(Request $request, string $username, int $id): array
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        abort_unless($blog, 404);

        return [$blog, $this->portal->visiblePhotos($blog, $request->user())->findOrFail($id)];
    }

    public function storePhotos(Request $request)
    {
        $data = $request->validate([
            'photos' => ['required', 'array', 'max:10'],
            'photos.*' => Images::rules(),
            'album' => ['nullable', 'string', 'max:80'],
            'caption' => ['nullable', 'string', 'max:200'],
        ]);

        $blog = $this->portal->ensureBlogForUser($request->user());
        foreach ($request->file('photos') as $file) {
            $this->media->storeUploadedMedia($request->user(), $blog, $file, 'photo')->update([
                'album' => trim((string) ($data['album'] ?? '')) ?: 'Ảnh của tôi',
                'caption' => trim((string) ($data['caption'] ?? '')) ?: null,
            ]);
        }
        $this->portal->invalidateBlogCache($blog);

        return redirect('/'.$blog->slug.'/album')->with('status', 'Đã tải ảnh lên album.');
    }

    public function deletePhoto(Request $request, int $id)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        $photo = MediaAsset::query()->where('blog_id', $blog->getKey())->where('kind', 'photo')->findOrFail($id);
        $this->media->deleteAsset($photo);
        $this->portal->invalidateBlogCache($blog);

        return redirect('/'.$blog->slug.'/album')->with('status', 'Đã xóa ảnh.');
    }

    public function profileView(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        return $this->responseModule(
            $this->portal->profileSubPageData($blog, $request->user(), $request),
            'profile'
        );
    }

    public function storeGuestbook(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        $data = $request->validate([
            'content' => ['required', 'string', 'max:600'],
            'is_private' => ['nullable', 'boolean'],
        ]);

        app(\App\Modules\Friends\Services\BlockService::class)->refuseIfBlocked($request->user(), (int) $blog->user_id);

        $entry = GuestbookEntry::query()->create([
            'blog_id' => $blog->getKey(),
            'author_id' => $request->user()->getKey(),
            'content' => trim((string) $data['content']),
            'is_private' => (bool) ($data['is_private'] ?? false),
        ]);

        $this->portal->invalidateBlogCache($blog);

        if ($this->wantsJsonResponse($request) || $request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $entry->getKey()], 201);
        }

        return redirect('/'.$blog->slug.'/guestbook')->with('status', trans('y360.portal.guestbook_saved'));
    }

    public function deleteGuestbook(Request $request, int $id)
    {
        $entry = GuestbookEntry::query()->with('blog')->findOrFail($id);
        $viewer = $request->user();

        $isAuthor = (int) $viewer->getKey() === (int) $entry->author_id;
        $isOwner = $entry->blog && (int) $viewer->getKey() === (int) $entry->blog->user_id;
        if (! $isAuthor && ! $isOwner) {
            abort(403);
        }

        $slug = $entry->blog?->slug ?? $viewer->username;
        $blog = $entry->blog;
        $entry->delete();
        if ($blog) {
            $this->portal->invalidateBlogCache($blog);
        }

        return redirect('/'.$slug.'/guestbook')->with('status', trans('y360.portal.guestbook_deleted'));
    }

    public function addFavorite(Request $request, string $username)
    {
        $target = $this->portal->resolveBySlugOrUsername($username);
        if (! $target) {
            abort(404);
        }

        $viewerBlog = $this->portal->ensureBlogForUser($request->user());
        if ($viewerBlog->getKey() !== $target->getKey()) {
            FavoriteBlog::query()->firstOrCreate(
                ['blog_id' => $viewerBlog->getKey(), 'target_blog_id' => $target->getKey()],
                ['note' => mb_substr(trim((string) $request->input('note', '')), 0, 160) ?: null]
            );
            $this->portal->invalidateBlogCache($viewerBlog);
        }

        return redirect('/'.$target->slug)->with('status', trans('y360.portal.favorite_added'));
    }

    public function removeFavorite(Request $request, string $username)
    {
        $target = $this->portal->resolveBySlugOrUsername($username);
        if (! $target) {
            abort(404);
        }

        $viewerBlog = $this->portal->ensureBlogForUser($request->user());
        FavoriteBlog::query()
            ->where('blog_id', $viewerBlog->getKey())
            ->where('target_blog_id', $target->getKey())
            ->delete();
        $this->portal->invalidateBlogCache($viewerBlog);

        return redirect('/'.$target->slug)->with('status', trans('y360.portal.favorite_removed'));
    }

    public function reportBlog(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
        }

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:60'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        BlogReport::query()->create([
            'blog_id' => $blog->getKey(),
            'reporter_id' => $request->user()?->getKey(),
            'reason' => trim((string) $data['reason']),
            'details' => isset($data['details']) ? trim((string) $data['details']) : null,
            'status' => 'open',
        ]);

        if ($this->wantsJsonResponse($request) || $request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => trans('y360.portal.report_sent')], 201);
        }

        return redirect('/'.$blog->slug)->with('status', trans('y360.portal.report_sent'));
    }

    public function saveLayout(Request $request)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        $data = $request->validate([
            'layout_preset' => ['required', 'string', 'max:40'],
            'zones' => ['nullable'],
            'modules' => ['nullable', 'array'],
        ]);

        $zones = $data['zones'] ?? null;
        if (is_string($zones)) {
            $decoded = json_decode($zones, true);
            $zones = is_array($decoded) ? $decoded : null;
        }

        $updated = $this->portal->saveLayout(
            $blog,
            (string) $data['layout_preset'],
            is_array($zones) ? $zones : null,
            is_array($data['modules'] ?? null) ? $data['modules'] : []
        );

        if ($this->wantsJsonResponse($request) || $request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => trans('y360.portal.layout_saved'),
                'layout_preset' => $updated->layout_preset,
                'layout_schema' => $updated->layout_schema,
            ]);
        }

        return redirect('/cai-dat-blog')->with('status', trans('y360.portal.layout_saved'));
    }

    public function undoLayout(Request $request)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        $undone = $this->portal->undoLayout($blog);

        if ($this->wantsJsonResponse($request) || $request->expectsJson()) {
            $fresh = $blog->fresh();

            return response()->json([
                'ok' => $undone,
                'layout_preset' => $fresh->layout_preset,
                'layout_schema' => $fresh->layout_schema,
            ]);
        }

        return redirect()->back()->with('status', $undone ? trans('y360.portal.layout_undone') : 'Không có lịch sử bố cục để hoàn tác.');
    }

    public function saveTheme(Request $request)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        $data = $request->validate([
            'base_preset_id' => ['required', 'string', 'max:50'],
            'is_plus' => ['nullable', 'boolean'],
            'apply_preset_tokens' => ['nullable', 'boolean'],
            'blog_bg_color' => ['nullable', 'string', 'max:40'],
            'module_surface_bg' => ['nullable', 'string', 'max:50'],
            'module_title_color' => ['nullable', 'string', 'max:50'],
            'module_title_text_color' => ['nullable', 'string', 'max:50'],
            'blog_text_color' => ['nullable', 'string', 'max:40'],
            'blog_link_color' => ['nullable', 'string', 'max:40'],
            'blog_border_color' => ['nullable', 'string', 'max:50'],
            'module_backdrop_blur' => ['nullable', 'integer', 'min:0', 'max:20'],
            'module_opacity' => ['nullable', 'numeric', 'min:0.35', 'max:1'],
            'blog_bg_attachment' => ['nullable', 'in:scroll,fixed'],
            'blog_font' => ['nullable', 'string', 'max:32'],
            'blog_bg_pattern' => ['nullable', 'string', 'max:32'],
            'blog_cursor' => ['nullable', 'string', 'max:32'],
            'remove_bg_image' => ['nullable', 'boolean'],
            'raw_custom_css' => ['nullable', 'string', 'max:40000'],
            'bg_image' => ['nullable', ...Images::rules()],
            'cursor_image' => ['nullable', 'file', 'max:512'],
        ]);

        $result = $this->portal->saveThemeAndCss(
            $blog,
            $data,
            $request->file('bg_image'),
            $request->file('cursor_image')
        );

        if ($this->wantsJsonResponse($request) || $request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => trans('y360.portal.theme_saved'),
                'warnings' => $result['warnings'],
                'css_url' => $this->portal->themeCssUrl($result['blog']),
                'sanitized_css' => (string) ($result['blog']->activeTheme?->sanitized_css ?? ''),
            ]);
        }

        $back = $request->input('return') === 'blog' ? '/'.$blog->slug : '/cai-dat-blog';
        $redirect = redirect($back)->with('status', trans('y360.portal.theme_saved'));
        if ($result['warnings'] !== []) {
            $redirect->with('y360_css_warnings', $result['warnings']);
        }

        return $redirect;
    }

    public function storeCustomModule(Request $request)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'content_text' => ['nullable', 'string', 'max:10000'],
            'hide_title' => ['nullable', 'boolean'],
            'zone' => ['nullable', 'string', 'max:20'],
        ]);

        $mod = $this->portal->addCustomModule(
            $blog,
            (string) $data['title'],
            (string) ($data['content_text'] ?? ''),
            (bool) ($data['hide_title'] ?? false),
            (string) ($data['zone'] ?? 'col_right')
        );

        if ($this->wantsJsonResponse($request) || $request->expectsJson()) {
            return response()->json(['ok' => true, 'module_key' => $mod->module_key], 201);
        }

        return redirect($this->moduleReturnUrl($request, $blog->slug))->with('status', trans('y360.portal.custom_module_added'));
    }

    public function updateModule(Request $request, string $moduleKey)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        $module = $blog->modules()->where('module_key', $moduleKey)->firstOrFail();

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:80'],
            'hide_title' => ['nullable', 'boolean'],
            'is_visible' => ['nullable', 'boolean'],
            'content_text' => ['nullable', 'string', 'max:10000'],
            'content_blocks' => ['nullable'],
            'link_url' => ['nullable', 'url:http,https', 'max:500'],
            'banner_image' => ['nullable', ...Images::rules()],
        ]);

        $updated = $this->portal->updateModule($blog, $module, $data, $request->file('banner_image'));

        if ($this->wantsJsonResponse($request) || $request->expectsJson()) {
            return response()->json(['ok' => true, 'module' => $updated]);
        }

        return redirect('/cai-dat-blog')->with('status', trans('y360.portal.custom_module_updated'));
    }

    public function deleteCustomModule(Request $request, string $moduleKey)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        $module = $blog->modules()->where('module_key', $moduleKey)->firstOrFail();
        $this->portal->deleteCustomModule($blog, $module);

        if ($this->wantsJsonResponse($request) || $request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect($this->moduleReturnUrl($request, $blog->slug))->with('status', trans('y360.portal.custom_module_deleted'));
    }

    /** Thao tác từ chế độ Bố trí thì quay lại blog, còn lại quay về Blog Studio. */
    private function moduleReturnUrl(Request $request, string $slug): string
    {
        return $request->input('return') === 'blog' ? '/'.$slug.'?edit_layout=1' : '/cai-dat-blog';
    }

    public function storeFolder(Request $request)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $folder = $this->portal->createFolder($blog, (string) $data['name'], $data['description'] ?? null);

        if ($this->wantsJsonResponse($request) || $request->expectsJson()) {
            return response()->json(['ok' => true, 'folder' => $folder], 201);
        }

        return redirect('/cai-dat-blog')->with('status', trans('y360.portal.folder_created'));
    }

    public function deleteFolder(Request $request, int $id)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        Folder::query()->where('blog_id', $blog->getKey())->where('id', $id)->delete();
        $this->portal->invalidateBlogCache($blog);

        return redirect('/cai-dat-blog')->with('status', trans('y360.portal.folder_deleted'));
    }

    public function saveAudio(Request $request)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        $data = $request->validate([
            'audio_enabled' => ['nullable', 'boolean'],
            'audio_provider' => ['required', 'in:none,upload,spotify,soundcloud,youtube'],
            'audio_title' => ['nullable', 'string', 'max:120'],
            'audio_artist' => ['nullable', 'string', 'max:80'],
            'audio_url' => ['nullable', 'string', 'max:500'],
            'audio_autoplay_opt_in' => ['nullable', 'boolean'],
            'audio_file' => ['nullable', 'file', 'max:15360'],
        ]);

        $audio = $this->portal->saveAudioConfig($blog, $data, $request->file('audio_file'));

        if ($this->wantsJsonResponse($request) || $request->expectsJson()) {
            return response()->json(['ok' => true, 'audio_config' => $audio]);
        }

        return redirect('/cai-dat-blog')->with('status', trans('y360.portal.audio_saved'));
    }

    public function uploadMedia(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:5120'],
            'kind' => ['nullable', 'in:image,background,banner,cursor,audio'],
        ]);

        $blog = $this->portal->ensureBlogForUser($request->user());
        $asset = $this->media->storeUploadedMedia(
            $request->user(),
            $blog,
            $request->file('file'),
            (string) $request->input('kind', 'image')
        );

        return response()->json([
            'ok' => true,
            'id' => $asset->getKey(),
            'url' => $asset->url(),
            'width' => $asset->width,
            'height' => $asset->height,
            'mime_type' => $asset->mime_type,
        ], 201);
    }

    public function exportZip(Request $request)
    {
        $blog = $this->portal->ensureBlogForUser($request->user());
        $zipPath = $this->exporter->buildArchive($blog);

        return response()
            ->download($zipPath, basename($zipPath), ['Content-Type' => 'application/zip'])
            ->deleteFileAfterSend(true);
    }
}
