<?php

namespace App\Observers;

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserModelObserver
{
    /**
     * Handle the user "created" event.
     */
    public function created(User $user): void
    {
        //
        if ($user->id === 1) {

            $adminRole = Role::firstOrCreate(['name' => 'admin']);
            $user->assignRole($adminRole);
            $manageUsers = Permission::firstOrCreate(['name' => 'manage_users']);
            $assignTasks = Permission::firstOrCreate(['name' => 'assign_tasks']);
            $adminRole->givePermissionTo([$manageUsers, $assignTasks]);
        }
    }

    /**
     * Handle the user "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the user "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the user "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the user "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
