<?php

namespace App\Policies;

use App\Models\User;

class NotificationPolicy
{
    /**
     * Determine whether the user can view notifications list.
     */
    public function viewAny(User $user): bool
    {
        return $user->isManager();
    }
}