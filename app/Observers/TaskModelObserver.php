<?php

namespace App\Observers;

use App\Models\task;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TaskAssignmentNotification;
use App\Notifications\TaskModifiedNotification;
class TaskModelObserver
{
    /**
     * Handle the task "created" event.
     */
    public function created(task $task): void
    {
        //
        $user = $task->assignedUser;
        Notification::send($user, new TaskAssignmentNotification($task));
    }

    /**
     * Handle the task "updated" event.
     */
    public function updated(task $task): void
    {
        if($task->wasChanged('status_id') || $task->wasChanged('description')){
            $user = $task->assignedUser;
            Notification::send($user, new TaskModifiedNotification($task));
        }
    }

    /**
     * Handle the task "deleted" event.
     */
    public function deleted(task $task): void
    {
        //
    }

    /**
     * Handle the task "restored" event.
     */
    public function restored(task $task): void
    {
        //
    }

    /**
     * Handle the task "force deleted" event.
     */
    public function forceDeleted(task $task): void
    {
        //
    }
}
