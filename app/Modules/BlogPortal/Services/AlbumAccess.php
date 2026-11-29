<?php

namespace App\Modules\BlogPortal\Services;

use App\Modules\BlogPortal\Models\Blog;
use App\Modules\Friends\Services\BlockService;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Ai xem được album nào (cùng các mức như bài viết). Chỉ chặn việc hiển thị trên trang:
 * ai đã có địa chỉ tệp trong /storage vẫn mở được tệp đó.
 */
class AlbumAccess
{
    public function __construct(private FriendServiceInterface $friends, private BlockService $blocks) {}

    /** @return array<string, string> tên album => mức xem (album công khai không có mặt) */
    public function settings(Blog $blog): array
    {
        return DB::table('album_settings')->where('blog_id', $blog->getKey())->pluck('visibility', 'name')->all();
    }

    /** @return list<string> album người xem không được thấy */
    public function hidden(Blog $blog, ?User $viewer): array
    {
        $owner = (int) $blog->user_id;
        if ($viewer && (int) $viewer->getKey() === $owner) {
            return [];
        }
        $friend = $viewer && $this->friends->areFriends($viewer, $owner);
        $circle = $friend ? $this->blocks->circleOf($owner, (int) $viewer->getKey()) : '';
        $hidden = [];
        foreach ($this->settings($blog) as $name => $visibility) {
            $allowed = $visibility === 'public' || ($friend && ($visibility === 'friends' || $visibility === $circle));
            if (! $allowed) {
                $hidden[] = (string) $name;
            }
        }

        return $hidden;
    }

    public function set(Blog $blog, string $name, string $visibility): void
    {
        $key = ['blog_id' => $blog->getKey(), 'name' => $name];
        if ($visibility === 'public') {
            DB::table('album_settings')->where($key)->delete();

            return;
        }
        DB::table('album_settings')->updateOrInsert($key, ['visibility' => $visibility, 'updated_at' => now()]);
    }
}
