<?php

namespace App\Modules\Groups\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Friends\Services\BlockService;
use App\Modules\Groups\Models\Group;
use App\Modules\Groups\Models\GroupReply;
use App\Modules\Groups\Models\GroupTopic;
use App\Modules\User\Models\User;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

/**
 * Nhóm sở thích: ai cũng đọc được, thành viên mới được đăng. Chủ nhóm xóa được bài trong nhóm,
 * biên tập viên (quyền xóa bình luận) xóa được ở mọi nhóm.
 */
class GroupController extends WebController
{
    protected $module = 'groups';

    public function __construct(private BlockService $blocks)
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        $query = mb_substr(trim((string) $request->query('q', '')), 0, 80);
        $mine = $request->user()
            ? Group::query()->whereHas('members', fn ($q) => $q->where('user_id', $request->user()->getKey()))->withCount(['members', 'topics'])->orderBy('name')->get()
            : collect();
        $all = Group::query()->withCount(['members', 'topics'])
            ->when($query !== '', fn ($q) => $q->whereLike('name', '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $query).'%'))
            ->orderByDesc('members_count')->orderByDesc('id')->limit(40)->get();

        return $this->responseModule($this->base($request) + [
            'query' => $query,
            'groups' => $all->map(fn (Group $g) => $this->card($g))->values()->all(),
            'myGroups' => $mine->map(fn (Group $g) => $this->card($g))->values()->all(),
        ], 'index');
    }

    public function show(Request $request, string $slug)
    {
        $group = $this->group($slug)->load('owner')->loadCount(['members', 'topics']);
        $viewer = $request->user();
        $topics = $group->topics()->with('user')->withCount('replies')
            ->whereNotIn('user_id', $this->hidden($viewer))->orderByDesc('last_activity_at')->orderByDesc('id')->limit(100)->get();

        return $this->responseModule($this->base($request) + [
            'group' => $this->card($group) + [
                'owner_name' => $group->owner->effectiveDisplayName(),
                'owner_url' => '/'.$group->owner->username,
            ],
            'topics' => $topics->map(fn (GroupTopic $t) => [
                'id' => (int) $t->getKey(),
                'title' => (string) $t->title,
                'url' => '/nhom/'.$group->slug.'/chu-de/'.$t->getKey(),
                'author' => $t->user->effectiveDisplayName(),
                'avatar' => $t->user->smallAvatarUrl(),
                'replies' => (int) $t->replies_count,
                'time_label' => $t->last_activity_at->diffForHumans(),
            ])->values()->all(),
            'isMember' => $viewer !== null && $this->isMember($group, $viewer),
            'isOwner' => (int) $viewer?->getKey() === (int) $group->owner_id,
            'canDeleteGroup' => $viewer !== null && $this->moderates($group, $viewer),
        ], 'show');
    }

    public function topic(Request $request, string $slug, int $id)
    {
        $group = $this->group($slug);
        $viewer = $request->user();
        $hidden = $this->hidden($viewer);
        $topic = $group->topics()->with('user')->whereNotIn('user_id', $hidden)->findOrFail($id);
        $me = (int) $viewer?->getKey();
        $moderates = $viewer !== null && $this->moderates($group, $viewer);
        $person = fn (User $u) => ['author' => $u->effectiveDisplayName(), 'author_url' => '/'.$u->username, 'avatar' => $u->smallAvatarUrl()];

        return $this->responseModule($this->base($request) + [
            'group' => ['name' => (string) $group->name, 'slug' => (string) $group->slug, 'url' => '/nhom/'.$group->slug],
            'topic' => $person($topic->user) + [
                'id' => (int) $topic->getKey(),
                'title' => (string) $topic->title,
                'body' => (string) $topic->body,
                'body_html' => \App\Support\Emoticons::text($topic->body),
                'time_label' => SiteSettings::date($topic->created_at, true),
                'can_delete' => $moderates || $me === (int) $topic->user_id,
            ],
            'replies' => $topic->replies()->with('user')->whereNotIn('user_id', $hidden)->oldest('id')->get()
                ->map(fn (GroupReply $r) => $person($r->user) + [
                    'id' => (int) $r->getKey(),
                    'content' => (string) $r->content,
                    'content_html' => \App\Support\Emoticons::text($r->content),
                    'time_label' => SiteSettings::date($r->created_at, true),
                    'can_delete' => $moderates || ($me !== 0 && $me === (int) $r->user_id),
                ])->values()->all(),
            'isMember' => $viewer !== null && $this->isMember($group, $viewer),
        ], 'topic');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
        ], ['name.min' => 'Tên nhóm cần ít nhất 3 ký tự.']);
        $base = substr(Str::slug($data['name']) ?: 'nhom', 0, 80);
        $slug = $base;
        for ($i = 2; Group::query()->where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }
        $group = Group::query()->create([
            'owner_id' => $request->user()->getKey(), 'slug' => $slug,
            'name' => trim($data['name']), 'description' => trim((string) ($data['description'] ?? '')),
        ]);
        $group->members()->create(['user_id' => $request->user()->getKey()]);

        return redirect('/nhom/'.$slug)->with('status', 'Đã lập nhóm.');
    }

    public function join(Request $request, string $slug)
    {
        $group = $this->group($slug);
        $this->blocks->refuseIfBlocked($request->user(), (int) $group->owner_id);
        $group->members()->firstOrCreate(['user_id' => $request->user()->getKey()]);

        return redirect('/nhom/'.$slug)->with('status', 'Bạn đã vào nhóm.');
    }

    public function leave(Request $request, string $slug)
    {
        $group = $this->group($slug);
        abort_if((int) $group->owner_id === (int) $request->user()->getKey(), 422, 'Chủ nhóm không rời nhóm được; hãy giải tán nhóm.');
        $group->members()->where('user_id', $request->user()->getKey())->delete();

        return redirect('/nhom/'.$slug)->with('status', 'Bạn đã rời nhóm.');
    }

    public function destroy(Request $request, string $slug)
    {
        $group = $this->group($slug);
        abort_unless($this->moderates($group, $request->user()), 403);
        $group->delete();

        return redirect('/nhom')->with('status', 'Đã giải tán nhóm.');
    }

    public function storeTopic(Request $request, string $slug)
    {
        $group = $this->group($slug);
        $this->mustPost($group, $request->user());
        $data = $request->validate(['title' => ['required', 'string', 'max:160'], 'content' => ['required', 'string', 'max:5000']]);
        $topic = $group->topics()->create([
            'user_id' => $request->user()->getKey(), 'title' => trim($data['title']), 'body' => trim($data['content']), 'last_activity_at' => now(),
        ]);

        return redirect('/nhom/'.$slug.'/chu-de/'.$topic->getKey())->with('status', 'Đã đăng chủ đề.');
    }

    public function reply(Request $request, string $slug, int $id)
    {
        $group = $this->group($slug);
        $topic = $group->topics()->findOrFail($id);
        $this->mustPost($group, $request->user());
        $this->blocks->refuseIfBlocked($request->user(), (int) $topic->user_id);
        $data = $request->validate(['content' => ['required', 'string', 'max:2000']]);
        $topic->replies()->create(['user_id' => $request->user()->getKey(), 'content' => trim($data['content'])]);
        $topic->update(['last_activity_at' => now()]);

        return redirect('/nhom/'.$slug.'/chu-de/'.$id)->with('status', 'Đã trả lời.');
    }

    public function destroyTopic(Request $request, int $id)
    {
        $topic = GroupTopic::query()->with('group')->findOrFail($id);
        abort_unless((int) $topic->user_id === (int) $request->user()->getKey() || $this->moderates($topic->group, $request->user()), 403);
        $topic->delete();

        return redirect('/nhom/'.$topic->group->slug)->with('status', 'Đã xóa chủ đề.');
    }

    public function destroyReply(Request $request, int $id)
    {
        $reply = GroupReply::query()->with('topic.group')->findOrFail($id);
        abort_unless((int) $reply->user_id === (int) $request->user()->getKey() || $this->moderates($reply->topic->group, $request->user()), 403);
        $reply->delete();

        return redirect('/nhom/'.$reply->topic->group->slug.'/chu-de/'.$reply->topic_id)->with('status', 'Đã xóa câu trả lời.');
    }

    private function base(Request $request): array
    {
        $viewer = $request->user();

        return [
            'pageTheme' => $viewer ? $viewer->effectiveTheme() : 'classic',
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
            'formErrors' => session('errors')?->getBag('default')->all() ?? [],
        ];
    }

    private function group(string $slug): Group
    {
        return Group::query()->where('slug', $slug)->firstOrFail();
    }

    private function card(Group $group): array
    {
        return [
            'slug' => (string) $group->slug,
            'name' => (string) $group->name,
            'description' => (string) $group->description,
            'url' => '/nhom/'.$group->slug,
            'members' => (int) $group->members_count,
            'topic_count' => (int) $group->topics_count,
        ];
    }

    private function hidden(?User $viewer): array
    {
        return $viewer ? $this->blocks->hiddenIds($viewer) : [];
    }

    private function isMember(Group $group, User $user): bool
    {
        return $group->members()->where('user_id', $user->getKey())->exists();
    }

    private function moderates(Group $group, User $user): bool
    {
        return (int) $group->owner_id === (int) $user->getKey() || Gate::forUser($user)->allows('admin.comments.delete');
    }

    private function mustPost(Group $group, User $user): void
    {
        $this->blocks->refuseIfBlocked($user, (int) $group->owner_id);
        abort_unless($this->isMember($group, $user), 403, 'Hãy vào nhóm trước khi đăng.');
    }
}
