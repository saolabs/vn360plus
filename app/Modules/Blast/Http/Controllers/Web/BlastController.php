<?php

namespace App\Modules\Blast\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Blast\Http\Requests\StoreBlastRequest;
use App\Modules\Blast\Models\Blast;
use App\Modules\Blast\Models\BlastReply;
use App\Modules\Blast\Services\BlastServiceInterface;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\Friends\Services\BlockService;
use Illuminate\Http\Request;

class BlastController extends WebController
{
    protected $module = 'blast';

    public function __construct(private BlastServiceInterface $blastService, private BlockService $blocks, private BlogPortalService $portal)
    {
        parent::__construct();
    }

    public function store(StoreBlastRequest $request)
    {
        $blast = $this->blastService->postBlast($request->user(), $request->validated());

        if ($this->wantsJsonResponse($request)) {
            return $this->response([
                'blast' => $blast->toViewArray(),
                'message' => trans('y360.blast.updated'),
            ], null, ['forceJson' => true, 'status' => 201]);
        }

        return redirect()->back()->with('status', trans('y360.blast.updated'));
    }

    public function show(Request $request, int $id)
    {
        $blast = Blast::query()->with(['user', 'replies.user'])->findOrFail($id);
        $viewer = $request->user();
        $me = (int) $viewer?->getKey();
        $owner = $blast->user;
        $hidden = $viewer ? $this->blocks->hiddenIds($viewer) : [];

        return $this->responseModule([
            'pageTheme' => $viewer ? $viewer->effectiveTheme() : 'classic',
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'blast' => $blast->toViewArray(),
            'owner' => ['name' => $owner->effectiveDisplayName(), 'url' => '/'.$owner->username, 'avatar' => $owner->avatarUrl()],
            'replies' => $blast->replies->reject(fn (BlastReply $r) => in_array((int) $r->user_id, $hidden, true))
                ->map(fn (BlastReply $r) => [
                    'id' => (int) $r->getKey(),
                    'content' => (string) $r->content,
                    'content_html' => \App\Support\Emoticons::text($r->content),
                    'name' => (string) $r->user?->effectiveDisplayName(),
                    'url' => '/'.$r->user?->username,
                    'avatar' => (string) $r->user?->smallAvatarUrl(),
                    'time_label' => $r->created_at?->diffForHumans() ?? '',
                    'can_delete' => $me !== 0 && ($me === (int) $r->user_id || $me === (int) $blast->user_id),
                ])->values()->all(),
            'canReply' => $viewer !== null && ! $this->blocks->between($me, (int) $blast->user_id),
        ], 'show');
    }

    public function reply(Request $request, int $id)
    {
        $blast = Blast::query()->findOrFail($id);
        $this->blocks->refuseIfBlocked($request->user(), (int) $blast->user_id);
        $data = $request->validate(['content' => ['required', 'string', 'max:300']]);
        $blast->replies()->create(['user_id' => $request->user()->getKey(), 'content' => trim($data['content'])]);
        $this->portal->invalidateUserBlog((int) $blast->user_id);

        return redirect('/blast/'.$id)->with('status', 'Đã trả lời Blast.');
    }

    public function destroyReply(Request $request, int $id)
    {
        $reply = BlastReply::query()->with('blast')->findOrFail($id);
        $me = (int) $request->user()->getKey();
        abort_unless($me === (int) $reply->user_id || $me === (int) $reply->blast->user_id, 403);
        $reply->delete();
        $this->portal->invalidateUserBlog((int) $reply->blast->user_id);

        return redirect('/blast/'.$reply->blast_id)->with('status', 'Đã xóa câu trả lời.');
    }
}
