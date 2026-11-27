<?php

namespace App\Modules\User\Models;

use App\Modules\Blast\Models\Blast;
use App\Modules\Blog\Models\Post;
use App\Modules\Friends\Models\Friendship;
use App\Modules\Lists\Models\UserList;
use App\Modules\Visitors\Models\ProfileVisit;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Saola\Core\Models\Authenticatable;

#[UseFactory(UserFactory::class)]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'username',
        'display_name',
        'email',
        'password',
        'avatar_path',
        'tagline',
        'about',
        'location',
        'birthday',
        'gender',
        'theme',
        'header_image_path',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected static function booted(): void
    {
        static::creating(function (self $user): void {
            $schema = Schema::connection($user->getConnectionName());
            if ($schema->hasColumn($user->getTable(), 'username')) {
                if (empty($user->username)) {
                    $base = Str::lower(Str::slug((string) ($user->name ?: 'user'), ''));
                    $base = preg_replace('/[^a-z0-9_.]/', '', $base) ?: 'user';
                    $base = substr($base, 0, 20);
                    do {
                        $candidate = $base.'_'.Str::lower(Str::random(5));
                    } while (static::on($user->getConnectionName())->where('username', $candidate)->exists());
                    $user->username = $candidate;
                } else {
                    $user->username = Str::lower((string) $user->username);
                }
            }

            if ($schema->hasColumn($user->getTable(), 'theme') && empty($user->theme)) {
                $user->theme = 'classic';
            }
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birthday' => 'date',
            'is_plus' => 'boolean',
        ];
    }

    public function blasts(): HasMany
    {
        return $this->hasMany(Blast::class, 'user_id')->latest('id');
    }

    public function latestBlast(): HasOne
    {
        return $this->hasOne(Blast::class, 'user_id')->latestOfMany('id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'user_id');
    }

    public function lists(): HasMany
    {
        return $this->hasMany(UserList::class, 'user_id');
    }

    public function sentFriendships(): HasMany
    {
        return $this->hasMany(Friendship::class, 'requester_id');
    }

    public function receivedFriendships(): HasMany
    {
        return $this->hasMany(Friendship::class, 'addressee_id');
    }

    public function profileVisits(): HasMany
    {
        return $this->hasMany(ProfileVisit::class, 'profile_user_id');
    }

    public function effectiveDisplayName(): string
    {
        return (string) ($this->display_name ?: $this->name ?: $this->username);
    }

    public function avatarUrl(): string
    {
        if ($this->avatar_path) {
            return Storage::disk('public')->url($this->avatar_path);
        }

        return '/static/saola/brand/default-avatar.svg';
    }

    public function headerImageUrl(): ?string
    {
        if (! $this->is_plus || ! $this->header_image_path) {
            return null;
        }

        return Storage::disk('public')->url($this->header_image_path);
    }

    public function effectiveTheme(): string
    {
        $themes = config('yahoo360.themes', []);
        $theme = (string) ($this->theme ?: 'classic');
        if (! isset($themes[$theme])) {
            return 'classic';
        }
        if (($themes[$theme]['plus'] ?? false) && ! $this->is_plus) {
            return 'classic';
        }

        return $theme;
    }

    public function toSummaryArray(): array
    {
        return [
            'id' => $this->getKey(),
            'username' => (string) $this->username,
            'name' => (string) $this->name,
            'display_name' => $this->effectiveDisplayName(),
            'avatar_url' => $this->avatarUrl(),
            'tagline' => (string) ($this->tagline ?? ''),
            'theme' => $this->effectiveTheme(),
            'is_plus' => (bool) $this->is_plus,
            'profile_url' => '/u/'.$this->username,
        ];
    }
}
