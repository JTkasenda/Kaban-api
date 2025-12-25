<?php

namespace App\Observers;

use App\Models\Task;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TaskAssignmentNotification;
use App\Notifications\TaskModifiedNotification;

class TaskModelObserver
{
    /**
     * Handle the task "created" event.
     */
    public function created(Task $task): void
    {
        //
        $user = $task->assignedUser;
        Notification::send($user, new TaskAssignmentNotification($task));
    }

    /**
     * Handle the task "updated" event.
     */
    public function updated(Task $task): void
    {
        if ($task->wasChanged('status_id') || $task->wasChanged('description')) {
            $user = $task->assignedUser;
            Notification::send($user, new TaskModifiedNotification($task));
        }
        // if ($task->wasChanged('description') && $task->status_id !== 1 ) {
        //     $task->status_id = 1;
        //     $task->save();
        // }
    }

    /**
     * Handle the task "deleted" event.
     */
    public function deleted(Task $task): void
    {
        //
    }

    /**
     * Handle the task "restored" event.
     */
    public function restored(Task $task): void
    {
        //
    }

    /**
     * Handle the task "force deleted" event.
     */
    public function forceDeleted(Task $task): void
    {
        //
    }
}
