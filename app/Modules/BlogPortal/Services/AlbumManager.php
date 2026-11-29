<?php

namespace App\Modules\BlogPortal\Services;

use App\Modules\BlogPortal\Models\Blog;
use App\Modules\BlogPortal\Models\MediaAsset;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Album là tên ghi trên ảnh; album_settings giữ thể loại, thứ tự, quyền xem và cả album chưa có ảnh. */
class AlbumManager
{
    /** @return list<array{name: string, category: string, position: int, visibility: string, photo_count: int}> */
    public function all(Blog $blog): array
    {
        $rows = DB::table('album_settings')->where('blog_id', $blog->getKey())->get()->keyBy('name');
        $counts = $this->photos($blog)->whereNotNull('album')->selectRaw('album, count(*) as total')->groupBy('album')->pluck('total', 'album');

        return $rows->keys()->merge($counts->keys())->map(fn ($name) => (string) $name)->unique()
            ->map(fn (string $name) => [
                // #key của view không được có dấu cách, mà tên album thì có.
                'key' => md5($name),
                'name' => $name,
                'category' => (string) ($rows[$name]->category ?? ''),
                'position' => (int) ($rows[$name]->position ?? 0),
                'visibility' => (string) ($rows[$name]->visibility ?? 'public'),
                'photo_count' => (int) ($counts[$name] ?? 0),
            ])
            ->sortBy([['position', 'asc'], ['name', 'asc']])->values()->all();
    }

    public function create(Blog $blog, string $name, ?string $category): void
    {
        $this->refuseTaken($blog, $name);
        $this->save($blog, $name, ['category' => $category, 'visibility' => 'public', 'created_at' => now()]);
    }

    public function update(Blog $blog, string $name, string $newName, array $values): void
    {
        abort_unless($this->exists($blog, $name), 404);
        DB::transaction(function () use ($blog, $name, $newName, $values): void {
            if ($newName !== $name) {
                $this->refuseTaken($blog, $newName);
                $this->photos($blog)->where('album', $name)->update(['album' => $newName]);
                DB::table('album_settings')->where(['blog_id' => $blog->getKey(), 'name' => $name])->update(['name' => $newName]);
            }
            $this->save($blog, $newName, $values);
        });
    }

    /** Chỉ xóa được album trống: ảnh phải xóa từng tấm ở trang album. */
    public function delete(Blog $blog, string $name): void
    {
        if ($this->photos($blog)->where('album', $name)->exists()) {
            throw ValidationException::withMessages(['name' => 'Album còn ảnh nên chưa xóa được.']);
        }
        DB::table('album_settings')->where(['blog_id' => $blog->getKey(), 'name' => $name])->delete();
    }

    private function save(Blog $blog, string $name, array $values): void
    {
        DB::table('album_settings')->updateOrInsert(['blog_id' => $blog->getKey(), 'name' => $name], [...$values, 'updated_at' => now()]);
    }

    private function exists(Blog $blog, string $name): bool
    {
        return DB::table('album_settings')->where(['blog_id' => $blog->getKey(), 'name' => $name])->exists()
            || $this->photos($blog)->where('album', $name)->exists();
    }

    private function refuseTaken(Blog $blog, string $name): void
    {
        if ($this->exists($blog, $name)) {
            throw ValidationException::withMessages(['name' => 'Đã có album tên “'.$name.'”.']);
        }
    }

    private function photos(Blog $blog)
    {
        return MediaAsset::query()->where('blog_id', $blog->getKey())->where('kind', 'photo');
    }
}
