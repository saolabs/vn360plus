<?php

namespace App\Modules\User\Models;

use App\Modules\Blast\Models\Blast;
use App\Modules\Blog\Models\Post;
use App\Modules\BlogPortal\Models\Blog;
use App\Modules\Friends\Models\Friendship;
use App\Modules\Lists\Models\UserList;
use App\Modules\Visitors\Models\ProfileVisit;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Saola\Core\Models\Authenticatable;
use Saola\Permission\Concerns\HasRoles;
use Saola\Permission\Contracts\PermissionSubject;

#[UseFactory(UserFactory::class)]
class User extends Authenticatable implements PermissionSubject
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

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
        'blog_title',
        'blog_description',
        'blog_signature',
        'blog_layout',
        'blog_font',
        'blog_bg_pattern',
        'posts_per_page',
        'default_visibility',
        'default_allow_comments',
        'blog_modules',
        'intro_video',
        'show_online',
        'interests',
        'extra_avatars',
    ];

    protected $hidden = ['password', 'remember_token', 'google_id'];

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
            if ($schema->hasColumn($user->getTable(), 'blog_layout') && empty($user->blog_layout)) {
                $user->blog_layout = 'left-sidebar';
            }
            if ($schema->hasColumn($user->getTable(), 'blog_font') && empty($user->blog_font)) {
                $user->blog_font = 'tahoma';
            }
            if ($schema->hasColumn($user->getTable(), 'blog_bg_pattern') && empty($user->blog_bg_pattern)) {
                $user->blog_bg_pattern = 'none';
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
            'posts_per_page' => 'integer',
            'default_allow_comments' => 'boolean',
            'notices_seen_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'show_online' => 'boolean',
            'blog_modules' => 'array',
            'interests' => 'array',
            'extra_avatars' => 'array',
        ];
    }

    public function blog(): HasOne
    {
        return $this->hasOne(Blog::class, 'user_id');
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

    public function effectiveBlogTitle(): string
    {
        return (string) ($this->blog_title ?: ('Blog của '.$this->effectiveDisplayName()));
    }

    public function effectiveBlogDescription(): string
    {
        return (string) ($this->blog_description ?: ($this->tagline ?: ''));
    }

    public function blogModulesConfig(): array
    {
        $defaults = [
            'show_blast' => true,
            'show_about' => true,
            'show_friends' => true,
            'show_visitors' => true,
            'show_lists' => true,
            'show_tags' => true,
            'show_custom_box' => false,
            'custom_box_title' => 'Góc chủ nhà',
            'custom_box_content' => '',
            'music_title' => '',
            'music_url' => '',
        ];

        $stored = is_array($this->blog_modules) ? $this->blog_modules : [];

        return [
            'show_blast' => (bool) ($stored['show_blast'] ?? $defaults['show_blast']),
            'show_about' => (bool) ($stored['show_about'] ?? $defaults['show_about']),
            'show_friends' => (bool) ($stored['show_friends'] ?? $defaults['show_friends']),
            'show_visitors' => (bool) ($stored['show_visitors'] ?? $defaults['show_visitors']),
            'show_lists' => (bool) ($stored['show_lists'] ?? $defaults['show_lists']),
            'show_tags' => (bool) ($stored['show_tags'] ?? $defaults['show_tags']),
            'show_custom_box' => (bool) ($stored['show_custom_box'] ?? $defaults['show_custom_box']),
            'custom_box_title' => (string) ($stored['custom_box_title'] ?? $defaults['custom_box_title']),
            'custom_box_content' => (string) ($stored['custom_box_content'] ?? $defaults['custom_box_content']),
            'music_title' => (string) ($stored['music_title'] ?? $defaults['music_title']),
            'music_url' => (string) ($stored['music_url'] ?? $defaults['music_url']),
        ];
    }

    public function blogSettingsSummary(): array
    {
        $layouts = config('yahoo360.blog_layouts', []);
        $fonts = config('yahoo360.blog_fonts', []);
        $patterns = config('yahoo360.blog_bg_patterns', []);

        $layout = (string) ($this->blog_layout ?: 'left-sidebar');
        if (! isset($layouts[$layout])) {
            $layout = 'left-sidebar';
        }

        $font = (string) ($this->blog_font ?: 'tahoma');
        if (! isset($fonts[$font])) {
            $font = 'tahoma';
        }

        $pattern = (string) ($this->blog_bg_pattern ?: 'none');
        if (! isset($patterns[$pattern])) {
            $pattern = 'none';
        }

        $perPage = (int) ($this->posts_per_page ?: 10);
        if (! in_array($perPage, config('yahoo360.posts_per_page_options', [5, 10, 15, 20]), true)) {
            $perPage = 10;
        }

        $visibility = (string) ($this->default_visibility ?: 'public');
        if (! in_array($visibility, Post::VISIBILITIES, true)) {
            $visibility = 'public';
        }

        return [
            'blog_title' => $this->effectiveBlogTitle(),
            'blog_title_raw' => (string) ($this->blog_title ?? ''),
            'blog_description' => $this->effectiveBlogDescription(),
            'blog_description_raw' => (string) ($this->blog_description ?? ''),
            'blog_signature' => (string) ($this->blog_signature ?? ''),
            'blog_layout' => $layout,
            'blog_font' => $font,
            'blog_bg_pattern' => $pattern,
            'posts_per_page' => $perPage,
            'default_visibility' => $visibility,
            'default_allow_comments' => (bool) ($this->default_allow_comments ?? true),
            'header_image_url' => $this->headerImageUrl() ?? '',
            ...$this->blogModulesConfig(),
        ];
    }

    public function avatarUrl(): string
    {
        if ($this->avatar_path) {
            return Storage::disk('public')->url($this->avatar_path);
        }

        return '/static/saola/brand/default-avatar.svg';
    }

    /** Cạnh bình luận, sổ lưu bút và danh sách bài (≤48px): 360° Plus dùng ảnh mặc định cỡ nhỏ riêng. */
    public function smallAvatarUrl(): string
    {
        return $this->avatar_path ? $this->avatarUrl() : '/static/saola/brand/default-avatar-small.svg';
    }

    /** Ảnh hiển thị phụ: 3 ô cố định, ô trống là chuỗi rỗng. @return list<string> địa chỉ ảnh */
    public function extraAvatarUrls(): array
    {
        return array_map(
            fn ($path) => $path ? Storage::disk('public')->url($path) : '',
            array_replace(['', '', ''], (array) $this->extra_avatars)
        );
    }

    public function headerImageUrl(): ?string
    {
        if (! $this->header_image_path) {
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
            'profile_url' => '/'.$this->username,
            // Số thông báo mới chỉ tính cho chính người đang đăng nhập (hiện ở đầu trang).
            ...((int) auth()->id() === (int) $this->getKey() ? ['unread' => $this->unreadNotices(), 'unread_messages' => app(\App\Modules\Chat\Services\ChatService::class)->unreadCount($this)] : []),
        ];
    }

    /** Có hoạt động trong 5 phút và không ẩn trạng thái. Chỉ đưa cho bạn bè xem. */
    public function isOnline(): bool
    {
        return ($this->show_online ?? true) && (bool) $this->last_seen_at?->gt(now()->subMinutes(5));
    }

    private function unreadNotices(): int
    {
        $memo = request()->attributes;
        if (! $memo->has('notices.unread')) {
            $memo->set('notices.unread', app(\App\Modules\Home\Services\NotificationService::class)->unread($this));
        }

        return (int) $memo->get('notices.unread');
    }
}
