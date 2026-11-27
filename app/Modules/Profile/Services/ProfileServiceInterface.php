<?php

namespace App\Modules\Profile\Services;

use App\Modules\User\Models\User;
use Illuminate\Http\UploadedFile;

interface ProfileServiceInterface
{
    public function profilePageData(User $owner, ?User $viewer): array;

    public function settingsPageData(User $user): array;

    public function updateSettings(User $user, array $data, ?UploadedFile $avatar = null, ?UploadedFile $headerImage = null): User;

    public function blogSettingsPageData(User $user): array;

    public function updateBlogSettings(User $user, array $data, ?UploadedFile $headerImage = null): User;
}
