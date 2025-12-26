<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ShortUrl;

class ShortUrlPolicy
{
    public function create(User $user): bool
    {
        // ❌ Nobody can create short URLs
        return false;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin','Member']);
    }
}
