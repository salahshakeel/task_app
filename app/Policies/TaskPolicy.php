<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return $user->isManager() || $task->assigned_user === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isManager();
    }

    public function update(User $user, Task $task): bool
    {
        return $user->isManager();
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->isManager();
    }

    public function updateStatus(User $user, Task $task): bool
    {
        return $task->assigned_user === $user->id;
    }

    public function viewStatusUpdates(User $user, Task $task): bool
    {
        return $user->isManager() ;
    }
}