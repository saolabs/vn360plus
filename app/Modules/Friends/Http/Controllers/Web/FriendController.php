<?php

namespace App\Modules\Friends\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;

class FriendController extends WebController
{
    protected $module = 'friends';

    public function __construct(private FriendServiceInterface $friendService)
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
            'friends' => $this->friendService->acceptedFriendsWithFriendship($viewer),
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
}
