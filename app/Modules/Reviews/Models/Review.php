<?php

namespace App\Modules\Reviews\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class Review extends Model
{
    public const KINDS = ['movie' => 'Phim', 'book' => 'Sách', 'music' => 'Nhạc', 'place' => 'Quán, địa điểm', 'product' => 'Sản phẩm'];

    protected $table = 'reviews';

    protected $fillable = ['user_id', 'kind', 'title', 'rating', 'content'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function toCard(?User $viewer = null): array
    {
        return [
            'id' => (int) $this->getKey(),
            'kind' => (string) $this->kind,
            'kind_label' => self::KINDS[$this->kind] ?? '',
            'title' => (string) $this->title,
            'stars' => str_repeat('★', $this->rating).str_repeat('☆', 5 - $this->rating),
            'rating' => (int) $this->rating,
            'content' => (string) $this->content,
            'content_html' => \App\Support\Emoticons::text($this->content),
            'author' => (string) $this->user?->effectiveDisplayName(),
            'author_url' => '/'.$this->user?->username,
            'avatar' => (string) $this->user?->smallAvatarUrl(),
            'time_label' => $this->created_at?->diffForHumans() ?? '',
            'can_delete' => $viewer !== null && ((int) $viewer->getKey() === (int) $this->user_id
                || \Illuminate\Support\Facades\Gate::forUser($viewer)->allows('admin.comments.delete')),
        ];
    }
}
