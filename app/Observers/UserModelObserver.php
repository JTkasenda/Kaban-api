<?php

namespace App\Observers;

use App\Models\user;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserModelObserver
{
    /**
     * Handle the user "created" event.
     */
    public function created(user $user): void
    {
        //
        if ($user->id === 1) {
            Role::create(['name' => 'admin']);
            $user->assignRole('admin');
            Permission::create(['name' => 'manage_users']);
            Permission::create(['name' => 'assign_tasks']);
            $role = Role::findByName('admin');
            $role->givePermissionTo('manage_users');
            $role->givePermissionTo('assign_tasks');
        }
    }

    /**
     * Handle the user "updated" event.
     */
    public function updated(user $user): void
    {
        //
    }

    /**
     * Handle the user "deleted" event.
     */
    public function deleted(user $user): void
    {
        //
    }

    /**
     * Handle the user "restored" event.
     */
    public function restored(user $user): void
    {
        //
    }

    /**
     * Handle the user "force deleted" event.
     */
    public function forceDeleted(user $user): void
    {
        //
    }
}
