<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TaskNonCompliantNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $task;
    public $updatedBy;

    /**
     * Create a new notification instance.
     */
    public function __construct($task, $updatedBy = null)
    {
        $this->task = $task;
        $this->updatedBy = $updatedBy;
    }

    /**
     * Delivery channels
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Database notification payload
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Task Marked as Non-Compliant',

            'message' => "The task '{$this->task->title}' has been marked as NON-COMPLIANT and requires managerial attention.",

            'task_id' => $this->task->id,

            'task_title' => $this->task->title,

            'assigned_user' => $this->task->assignedUser?->name ?? 'Unassigned',

            'corrective_action' => $this->task->corrective_action ?? 'No corrective action provided',

            'due_date' => optional($this->task->due_date)?->format('d M Y'),

            'updated_by' => $this->updatedBy?->name ?? 'System',

            'url' => route('tasks.show', $this->task->id),
        ];
    }

    /**
     * Array representation
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}