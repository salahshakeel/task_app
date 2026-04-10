<?php

namespace App\Services;

use App\Models\User;
use App\Models\Task;
use App\Notifications\TaskNonCompliantNotification;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
   public function notifyManager(Task $task): void
    {
        $manager = User::manager()->get();
        Notification::send($manager, new TaskNonCompliantNotification($task));
    }
}   