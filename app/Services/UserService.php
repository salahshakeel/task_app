<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    protected User $user;
    public function __construct(User $user)
    {
        $this->user = $user;
    }

     /**
     * Get the latest users excluding managers.
     *
     * @return Collection
     */

    public function getLatestUsers(): Collection
    {
        return $this->user
            ->notManager()
            ->latest()
            ->get();
    }

}