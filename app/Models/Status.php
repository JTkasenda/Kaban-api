<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    //
    protected $fillable = ['name'];
    public function Task(){
        return $this->belongsTo(Task::class);
    }
}
