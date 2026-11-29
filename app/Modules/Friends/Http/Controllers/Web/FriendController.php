<?php

namespace App\Modules\Friends\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\Friends\Services\BlockService;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;

class FriendController extends WebController
{
    protected $module = 'friends';

    public function __construct(private FriendServiceInterface $friendService, private BlockService $blocks, private BlogPortalService $portal)
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        $viewer = $request->user();

        return $this->responseModule([
            'pageTheme' => $viewer->effectiveTheme(),
            'authUser' => $viewer->toSummaryArray(),
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'friends' => $this->friendsWithCircle($viewer),
            'blocked' => $this->blocks->blockedList($viewer),
            'incoming' => $this->friendService->pendingIncoming($viewer),
            'outgoing' => $this->friendService->pendingOutgoing($viewer),
        ], 'index');
    }

    public function sendRequest(Request $request, string $username)
    {
        $target = User::query()->where('username', strtolower($username))->firstOrFail();
        $friendship = $this->friendService->sendRequest($request->user(), $target);

        $message = $friendship->status === 'accepted'
            ? 'Đã trở thành bạn bè với '.$target->effectiveDisplayName().'!'
            : 'Đã gửi lời mời kết bạn tới '.$target->effectiveDisplayName().'!';

        return redirect()->back()->with('status', $message);
    }

    public function accept(Request $request, int $id)
    {
        $friendship = $this->friendService->findFriendship($id);
        abort_unless($friendship, 404);
        $this->friendService->acceptRequest($request->user(), $friendship);

        return redirect()->back()->with('status', 'Đã chấp nhận lời mời kết bạn!');
    }

    public function remove(Request $request, int $id)
    {
        $friendship = $this->friendService->findFriendship($id);
        abort_unless($friendship, 404);
        $this->friendService->removeFriendship($request->user(), $friendship);

        return redirect()->back()->with('status', 'Đã cập nhật danh sách bạn bè.');
    }

    public function block(Request $request, string $username)
    {
        $target = $this->user($username);
        $this->blocks->block($request->user(), $target);
        $this->portal->invalidateUserBlog((int) $target->getKey());
        $this->portal->invalidateUserBlog((int) $request->user()->getKey());

        return redirect()->back()->with('status', 'Đã đưa '.$target->effectiveDisplayName().' vào sổ đen.');
    }

    public function unblock(Request $request, string $username)
    {
        $target = $this->user($username);
        $this->blocks->unblock($request->user(), $target);

        return redirect()->back()->with('status', 'Đã bỏ chặn '.$target->effectiveDisplayName().'.');
    }

    public function circle(Request $request, string $username)
    {
        $target = $this->user($username);
        abort_unless($this->friendService->areFriends($request->user(), $target), 404);
        $data = $request->validate(['circle' => ['nullable', 'in:'.implode(',', array_keys(BlockService::CIRCLES))]]);
        $this->blocks->setCircle($request->user(), $target, (string) ($data['circle'] ?? ''));
        $this->portal->invalidateUserBlog((int) $request->user()->getKey());

        return redirect()->back()->with('status', 'Đã xếp nhóm cho '.$target->effectiveDisplayName().'.');
    }

    private function user(string $username): User
    {
        return User::query()->where('username', strtolower($username))->firstOrFail();
    }

    private function friendsWithCircle(User $viewer): array
    {
        $circles = $this->blocks->circles($viewer);

        return array_map(fn (array $f) => $f + ['circle' => $circles[$f['id']] ?? ''], $this->friendService->acceptedFriendsWithFriendship($viewer));
    }
}
