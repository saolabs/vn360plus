<?php

namespace App\Modules\BlogPortal\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\BlogPortal\Models\Testimonial;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;

/** Bạn bè viết lời giới thiệu về nhau; chủ hồ sơ duyệt rồi mới hiện. */
class TestimonialController extends WebController
{
    protected $module = 'blog-portal';

    public function __construct(private BlogPortalService $portal, private FriendServiceInterface $friends)
    {
        parent::__construct();
    }

    public function store(Request $request, string $username)
    {
        $blog = $this->portal->resolveBySlugOrUsername($username);
        abort_unless($blog, 404);
        abort_unless($this->friends->areFriends($request->user(), (int) $blog->user_id), 403, 'Chỉ bạn bè mới viết lời giới thiệu được.');
        $data = $request->validate(['content' => ['required', 'string', 'max:600']]);
        // Mỗi người một lời; viết lại thì phải duyệt lại.
        Testimonial::query()->updateOrCreate(
            ['subject_id' => $blog->user_id, 'author_id' => $request->user()->getKey()],
            ['content' => trim($data['content']), 'approved_at' => null],
        );

        return redirect('/'.$blog->slug.'/profile')->with('status', 'Đã gửi. Lời giới thiệu sẽ hiện sau khi chủ nhà duyệt.');
    }

    public function approve(Request $request, int $id)
    {
        $item = Testimonial::query()->findOrFail($id);
        abort_unless((int) $item->subject_id === (int) $request->user()->getKey(), 403);
        $item->update(['approved_at' => now()]);

        return redirect($this->profileUrl($item->subject))->with('status', 'Đã duyệt lời giới thiệu.');
    }

    public function destroy(Request $request, int $id)
    {
        $item = Testimonial::query()->findOrFail($id);
        $me = (int) $request->user()->getKey();
        abort_unless($me === (int) $item->subject_id || $me === (int) $item->author_id, 403);
        $url = $this->profileUrl($item->subject);
        $item->delete();

        return redirect($url)->with('status', 'Đã xóa lời giới thiệu.');
    }

    private function profileUrl(User $user): string
    {
        return '/'.$this->portal->ensureBlogForUser($user)->slug.'/profile';
    }
}
