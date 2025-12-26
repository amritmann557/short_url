<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Invitation;

class InvitationPolicy
{
    public function invite(User $user, string $roleName): bool
    {
        if ($user->hasRole('SuperAdmin')) {
            return $roleName === 'Admin';
        }
		
        if ($user->hasRole('Admin')) {
            return in_array($roleName, ['Sales', 'Manager']);
        }

        return false;
    }
}
