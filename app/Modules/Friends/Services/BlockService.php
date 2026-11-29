<?php

namespace App\Modules\Friends\Services;

use App\Modules\User\Models\User;
use Illuminate\Support\Facades\DB;

/** Sổ đen và nhóm bạn (gia đình, bạn thân). */
class BlockService
{
    public const CIRCLES = ['family' => 'Gia đình', 'close' => 'Bạn thân'];

    public const REFUSED = 'Bạn không thể tương tác với người này.';

    /** Chặn: hủy kết bạn, lời mời và nhóm của cả hai phía. */
    public function block(User $me, User $other): void
    {
        abort_if($me->is($other), 422, 'Không thể tự chặn mình.');
        DB::transaction(function () use ($me, $other): void {
            DB::table('user_blocks')->insertOrIgnore(['blocker_id' => $me->getKey(), 'blocked_id' => $other->getKey(), 'created_at' => now(), 'updated_at' => now()]);
            foreach ([[$me, $other], [$other, $me]] as [$a, $b]) {
                DB::table('friendships')->where('requester_id', $a->getKey())->where('addressee_id', $b->getKey())->delete();
                DB::table('friend_circles')->where('user_id', $a->getKey())->where('friend_id', $b->getKey())->delete();
            }
        });
    }

    public function unblock(User $me, User $other): void
    {
        DB::table('user_blocks')->where('blocker_id', $me->getKey())->where('blocked_id', $other->getKey())->delete();
    }

    public function hasBlocked(int $blocker, int $blocked): bool
    {
        return DB::table('user_blocks')->where('blocker_id', $blocker)->where('blocked_id', $blocked)->exists();
    }

    /** Một trong hai người đã chặn người kia. */
    public function between(User|int $a, User|int $b): bool
    {
        [$a, $b] = [$a instanceof User ? (int) $a->getKey() : $a, $b instanceof User ? (int) $b->getKey() : $b];

        return $this->hasBlocked($a, $b) || $this->hasBlocked($b, $a);
    }

    public function refuseIfBlocked(User|int $a, User|int $b): void
    {
        abort_if($this->between($a, $b), 403, self::REFUSED);
    }

    /** @return list<int> người tôi chặn hoặc đã chặn tôi */
    public function hiddenIds(User $me): array
    {
        $id = (int) $me->getKey();

        return DB::table('user_blocks')->where('blocker_id', $id)->pluck('blocked_id')
            ->merge(DB::table('user_blocks')->where('blocked_id', $id)->pluck('blocker_id'))
            ->map(fn ($v) => (int) $v)->unique()->values()->all();
    }

    public function blockedList(User $me): array
    {
        return User::query()->whereIn('id', DB::table('user_blocks')->where('blocker_id', $me->getKey())->select('blocked_id'))
            ->orderBy('username')->get()->map(fn (User $u) => $u->toSummaryArray())->all();
    }

    /** Xếp bạn vào nhóm; chuỗi rỗng là bỏ khỏi nhóm. */
    public function setCircle(User $me, User $friend, string $circle): void
    {
        $key = ['user_id' => $me->getKey(), 'friend_id' => $friend->getKey()];
        if (! isset(self::CIRCLES[$circle])) {
            DB::table('friend_circles')->where($key)->delete();

            return;
        }
        DB::table('friend_circles')->updateOrInsert($key, ['circle' => $circle, 'updated_at' => now()]);
    }

    /** @return array<int, string> friend_id => nhóm */
    public function circles(User $me): array
    {
        return DB::table('friend_circles')->where('user_id', $me->getKey())->pluck('circle', 'friend_id')->all();
    }

    public function circleOf(int $owner, int $friend): string
    {
        return (string) DB::table('friend_circles')->where('user_id', $owner)->where('friend_id', $friend)->value('circle');
    }
}
