<?php

namespace App\Models;

use App\Observers\TaskModelObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([TaskModelObserver::class])]
class Task extends Model
{
    //
    protected $fillable = ['description', 'status_id', 'user_id', 'assigned_user_id'];
    // protected $with =["status", "user", "assignedUser"];
    public function status(){
        return $this->belongsTo(Status::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function assignedUser(){
        return $this->belongsTo(User::class, "assigned_user_id");
    }

}
