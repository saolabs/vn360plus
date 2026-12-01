<?php

namespace App\Modules\Home\Services;

use App\Modules\Blast\Models\BlastReply;
use App\Modules\Blog\Models\Post;
use App\Modules\BlogPortal\Models\MediaComment;
use App\Modules\BlogPortal\Models\Testimonial;
use App\Modules\Groups\Models\GroupReply;
use App\Modules\BlogPortal\Models\Blog;
use App\Modules\BlogPortal\Models\GuestbookEntry;
use App\Modules\Comments\Models\Comment;
use App\Modules\Friends\Models\Friendship;
use App\Modules\Friends\Services\BlockService;
use App\Modules\User\Models\User;
use App\Support\Emoticons;
use Illuminate\Support\Str;

/**
 * Thông báo được suy ra từ dữ liệu sẵn có, chỉ lưu mốc "đã xem" của mỗi người: xóa bình luận hay hủy lời mời
 * thì thông báo tự mất, quyền xem luôn đúng.
 * ponytail: không đánh dấu đã đọc từng mục; cần thì thêm bảng notifications.
 */
class NotificationService
{
    public function __construct(private BlockService $blocks) {}

    /** Mới nhất đứng trước; $blogOnly bỏ các thông báo kết bạn. */
    public function recent(User $me, int $limit = 30, bool $blogOnly = false): array
    {
        $seen = $me->notices_seen_at;
        $items = collect();
        foreach ($this->sources($me) as [$query, $column, $map, $onBlog]) {
            if ($blogOnly && ! $onBlog) {
                continue;
            }
            foreach ($query->latest($column)->limit($limit)->get() as $row) {
                [$who, $action, $text, $url] = $map($row);
                $at = $row->{$column};
                $items->push([
                    'key' => class_basename($row).$row->getKey().$column,
                    'timestamp' => $at?->getTimestamp() ?? 0,
                    'time_label' => $at?->diffForHumans() ?? '',
                    'new' => $at && (! $seen || $at->gt($seen)),
                    'who' => (string) ($who?->effectiveDisplayName() ?? ''),
                    'avatar' => (string) ($who?->smallAvatarUrl() ?? ''),
                    'action' => $action,
                    // Mọi nguồn là chữ thường: không strip_tags (sẽ ăn mất mã như ">:D<"); text() tự thoát HTML.
                    'text' => $short = Str::limit(trim((string) $text), 90),
                    'text_html' => Emoticons::text($short),
                    'url' => $url,
                ]);
            }
        }

        return $items->sortByDesc('timestamp')->take($limit)->values()->all();
    }

    public function unread(User $me): int
    {
        $seen = $me->notices_seen_at;
        $total = 0;
        foreach ($this->sources($me) as [$query, $column]) {
            $total += $query->when($seen, fn ($q) => $q->where($q->getModel()->qualifyColumn($column), '>', $seen))->count();
        }

        return $total;
    }

    public function markSeen(User $me): void
    {
        $me->forceFill(['notices_seen_at' => now()])->saveQuietly();
        request()->attributes->remove('notices.unread');
    }

    /** @return list<array{0: \Illuminate\Database\Eloquent\Builder, 1: string, 2: \Closure, 3: bool}> */
    private function sources(User $me): array
    {
        $id = (int) $me->getKey();
        $skip = [$id, ...$this->blocks->hiddenIds($me)];
        $blog = Blog::query()->where('user_id', $id)->first();
        $home = '/'.($blog?->slug ?: $me->username);

        $sources = [
            [Comment::query()->with(['user', 'post.user'])->whereNotIn('user_id', $skip)
                ->whereHas('post', fn ($q) => $q->where('user_id', $id)), 'created_at',
                fn (Comment $c) => [$c->user, 'bình luận bài “'.$c->post->title.'”', $c->content, $c->post->url().'#comments'], true],
            // Trả lời bình luận của tôi trên blog người khác, chỉ khi tôi còn được xem bài đó.
            [Comment::query()->with(['user', 'post.user'])->whereNotIn('user_id', $skip)
                ->whereIn('parent_id', Comment::query()->where('user_id', $id)->select('id'))
                ->whereHas('post', fn ($q) => $q->visibleTo($me)->where('posts.user_id', '!=', $id)), 'created_at',
                fn (Comment $c) => [$c->user, 'trả lời bình luận của bạn ở bài “'.$c->post->title.'”', $c->content, $c->post->url().'#comments'], true],
            [BlastReply::query()->with('user')->whereNotIn('user_id', $skip)
                ->whereHas('blast', fn ($q) => $q->where('user_id', $id)), 'created_at',
                fn (BlastReply $r) => [$r->user, 'trả lời Blast của bạn', $r->content, '/blast/'.$r->blast_id], true],
            [Friendship::query()->with('requester')->whereNotIn('requester_id', $skip)->where('addressee_id', $id)
                ->where('status', Friendship::STATUS_PENDING), 'created_at',
                fn (Friendship $f) => [$f->requester, 'gửi lời mời kết bạn', '', '/ban-be'], false],
            [Friendship::query()->with('addressee')->whereNotIn('addressee_id', $skip)->where('requester_id', $id)
                ->where('status', Friendship::STATUS_ACCEPTED), 'updated_at',
                fn (Friendship $f) => [$f->addressee, 'đã đồng ý kết bạn', '', '/'.$f->addressee?->username], false],
        ];
        $sources[] = [Post::query()->with('user')->visibleTo($me)->whereNotIn('user_id', $skip)
            ->whereIn('quoted_post_id', Post::query()->where('user_id', $id)->select('id')), 'created_at',
            fn (Post $p) => [$p->user, 'trích dẫn bài của bạn', $p->title, $p->url()], true];
        $sources[] = [GroupReply::query()->with(['user', 'topic.group'])->whereNotIn('user_id', $skip)
            ->whereHas('topic', fn ($q) => $q->where('user_id', $id)), 'created_at',
            fn (GroupReply $r) => [$r->user, 'trả lời chủ đề “'.$r->topic->title.'”', $r->content, '/nhom/'.$r->topic->group->slug.'/chu-de/'.$r->topic_id], false];
        $sources[] = [Testimonial::query()->with('author')->whereNotIn('author_id', $skip)->where('subject_id', $id)->whereNull('approved_at'), 'updated_at',
            fn (Testimonial $t) => [$t->author, 'viết lời giới thiệu chờ bạn duyệt', $t->content, $home.'/profile'], false];
        if ($blog) {
            $sources[] = [MediaComment::query()->with(['user', 'asset'])->whereNotIn('user_id', $skip)
                ->whereHas('asset', fn ($q) => $q->where('blog_id', $blog->getKey())), 'created_at',
                fn (MediaComment $c) => [$c->user, 'bình luận ảnh của bạn', $c->content, $home.'/album/'.$c->media_asset_id], true];
            $sources[] = [GuestbookEntry::query()->with('author')->where('blog_id', $blog->getKey())->whereNotIn('author_id', $skip), 'created_at',
                fn (GuestbookEntry $e) => [$e->author, 'ghi vào sổ lưu bút', $e->content, $home.'/guestbook'], true];
        }

        return $sources;
    }
}
