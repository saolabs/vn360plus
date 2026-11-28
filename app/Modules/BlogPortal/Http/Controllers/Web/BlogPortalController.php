<?php

namespace App\Modules\BlogPortal\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\BlogPortal\Models\BlogReport;
use App\Modules\BlogPortal\Models\FavoriteBlog;
use App\Modules\BlogPortal\Models\Folder;
use App\Modules\BlogPortal\Models\GuestbookEntry;
use App\Modules\BlogPortal\Services\BlogExportService;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\BlogPortal\Services\MediaAssetService;
use Illuminate\Http\Request;

class BlogPortalController extends WebController
{
    protected $module = 'blog-portal';

    public function __construct(
        private BlogPortalService $portal,
        private MediaAssetService $media,
        private BlogExportService $exporter,
    ) {
        parent::__construct();
    }

    public function themeCss(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        if (! $blog) {
            abort(404);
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

        return redirect('/u/'.$blog->slug.'/guestbook')->with('status', trans('y360.portal.guestbook_saved'));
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

        return redirect('/u/'.$slug.'/guestbook')->with('status', trans('y360.portal.guestbook_deleted'));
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

        return redirect('/u/'.$target->slug)->with('status', trans('y360.portal.favorite_added'));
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

        return redirect('/u/'.$target->slug)->with('status', trans('y360.portal.favorite_removed'));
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

        return redirect('/u/'.$blog->slug)->with('status', trans('y360.portal.report_sent'));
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
            'bg_image' => ['nullable', 'file', 'max:5120'],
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

        $redirect = redirect('/cai-dat-blog')->with('status', trans('y360.portal.theme_saved'));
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

        return redirect('/cai-dat-blog')->with('status', trans('y360.portal.custom_module_added'));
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
            'banner_image' => ['nullable', 'file', 'max:5120'],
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

        return redirect('/cai-dat-blog')->with('status', trans('y360.portal.custom_module_deleted'));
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
