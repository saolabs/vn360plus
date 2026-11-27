<?php

namespace App\Modules\Blast\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class Blast extends Model
{
    protected $table = 'blasts';

    protected $fillable = [
        'user_id',
        'content',
        'icon',
        'link',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function symbol(): string
    {
        $emoticons = config('yahoo360.emoticons', []);

        return (string) ($emoticons[$this->icon]['symbol'] ?? '😊');
    }

    public function toViewArray(): array
    {
        return [
            'id' => $this->getKey(),
            'content' => (string) $this->content,
            'icon' => (string) $this->icon,
            'symbol' => $this->symbol(),
            'link' => $this->link ? (string) $this->link : '',
            'created_label' => $this->created_at?->diffForHumans() ?? '',
        ];
    }
}
