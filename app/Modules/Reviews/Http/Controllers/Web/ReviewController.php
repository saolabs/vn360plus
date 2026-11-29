<?php

namespace App\Modules\Reviews\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Friends\Services\BlockService;
use App\Modules\Reviews\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends WebController
{
    protected $module = 'reviews';

    public function index(Request $request, BlockService $blocks)
    {
        $viewer = $request->user();
        $kind = (string) $request->query('loai', '');
        $kind = isset(Review::KINDS[$kind]) ? $kind : '';
        $author = mb_strtolower(trim((string) $request->query('cua', '')));
        $reviews = Review::query()->with('user')
            ->when($kind !== '', fn ($q) => $q->where('kind', $kind))
            ->when($author !== '', fn ($q) => $q->whereHas('user', fn ($u) => $u->where('username', $author)))
            ->whereNotIn('user_id', $viewer ? $blocks->hiddenIds($viewer) : [])
            ->latest('id')->limit(40)->get();
        $kinds = [];
        foreach (Review::KINDS as $key => $label) {
            $kinds[] = ['key' => $key, 'label' => $label, 'url' => '/danh-gia?loai='.$key];
        }

        return $this->responseModule([
            'pageTheme' => $viewer ? $viewer->effectiveTheme() : 'classic',
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
            'activeKind' => $kind,
            'kinds' => $kinds,
            'reviews' => $reviews->map(fn (Review $r) => $r->toCard($viewer))->values()->all(),
        ], 'index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kind' => ['required', Rule::in(array_keys(Review::KINDS))],
            'title' => ['required', 'string', 'max:160'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'content' => ['required', 'string', 'max:2000'],
        ]);
        Review::query()->create(['user_id' => $request->user()->getKey(), 'rating' => (int) $data['rating']] + array_map('trim', $data));

        return redirect('/danh-gia')->with('status', 'Đã đăng bài đánh giá.');
    }

    public function destroy(Request $request, int $id)
    {
        $review = Review::query()->with('user')->findOrFail($id);
        abort_unless($review->toCard($request->user())['can_delete'], 403);
        $review->delete();

        return redirect('/danh-gia')->with('status', 'Đã xóa bài đánh giá.');
    }
}
