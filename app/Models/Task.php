<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //
    protected $fillable = ['description', 'status_id', 'user_id', 'assigned_user_id'];
    protected $with =["status", "user"];
    public function status(){
        return $this->hasOne(Status::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }

}
