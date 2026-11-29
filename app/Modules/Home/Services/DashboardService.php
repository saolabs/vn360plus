<?php

namespace App\Modules\Home\Services;

use App\Modules\Blog\Models\Post;
use App\Modules\BlogPortal\Models\Blog;
use App\Modules\BlogPortal\Models\GuestbookEntry;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;

/** Các khung quanh dòng tin ở trang chính của thành viên: blog của tôi, hoạt động mới, bạn bè, gợi ý. */
class DashboardService
{
    public function __construct(private CommunityService $community, private FriendServiceInterface $friends, private NotificationService $notifications) {}

    public function forMember(User $me): array
    {
        $id = (int) $me->getKey();
        $blog = Blog::query()->where('user_id', $id)->first();
        $home = '/'.($blog?->slug ?: $me->username);
        $friendIds = $this->friends->friendIds($me);
        $mine = fn () => Post::query()->where('user_id', $id);
        $page = $this->community->pageData();
        $known = collect([$id, ...$friendIds])->map(fn ($known) => 'user-'.$known);

        return [
            'myStats' => [
                ['key' => 'posts', 'label' => 'Bài viết', 'value' => $mine()->count(), 'url' => '/'.$me->username.'/blog'],
                ['key' => 'views', 'label' => 'Lượt xem', 'value' => (int) $mine()->sum('view_count'), 'url' => $home],
                ['key' => 'friends', 'label' => 'Bạn bè', 'value' => count($friendIds), 'url' => '/ban-be'],
                ['key' => 'guestbook', 'label' => 'Lưu bút', 'value' => $blog ? GuestbookEntry::query()->where('blog_id', $blog->getKey())->count() : 0, 'url' => $home.'/guestbook'],
            ],
            'myUrl' => $home,
            'myPosts' => $mine()->with('user')->withCount('comments')->latest('published_at')->latest('id')->limit(4)->get()
                ->map(fn (Post $p) => [
                    'id' => (int) $p->getKey(),
                    'title' => (string) $p->title,
                    'url' => $p->url(),
                    'meta' => $p->visibilityLabel().' · '.(int) $p->view_count.' xem · '.$p->comments_count.' bình luận',
                ])->all(),
            'activity' => $this->notifications->recent($me, 6, true),
            'myFriends' => User::query()->whereKey($friendIds)->orderBy('username')->limit(12)->get()
                ->map(fn (User $u) => ['username' => (string) $u->username, 'name' => $u->effectiveDisplayName(), 'avatar' => $u->smallAvatarUrl(), 'online' => $u->isOnline()])->all(),
            'suggestions' => collect($page['featuredBloggers'])->reject(fn (array $card) => $known->contains($card['key']))->take(4)->values()->all(),
            'latestPosts' => array_slice($page['latestPosts'], 0, 5),
            'notices' => $page['notices'],
            'hotTopics' => $page['hotTopics'],
        ];
    }
}
