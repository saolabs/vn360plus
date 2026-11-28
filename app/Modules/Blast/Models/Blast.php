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
        'mood_type',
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

    public function moodMeta(): array
    {
        $moods = config('yahoo360.blast_moods', []);
        $type = (string) ($this->mood_type ?: 'spoken');
        $meta = $moods[$type] ?? ['label' => 'Nói', 'symbol' => '💬'];

        return [
            'type' => isset($moods[$type]) ? $type : 'spoken',
            'label' => (string) $meta['label'],
            'symbol' => (string) $meta['symbol'],
        ];
    }

    public function toViewArray(): array
    {
        $mood = $this->moodMeta();

        return [
            'id' => $this->getKey(),
            'content' => (string) $this->content,
            'icon' => (string) $this->icon,
            'symbol' => $this->symbol(),
            'mood_type' => $mood['type'],
            'mood_label' => $mood['label'],
            'mood_symbol' => $mood['symbol'],
            'link' => $this->link ? (string) $this->link : '',
            'created_label' => $this->created_at?->diffForHumans() ?? '',
        ];
    }
}
