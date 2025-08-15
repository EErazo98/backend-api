<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskState extends Model
{
    protected $table = 'task_states';

    public $timestamps = false;
    
    protected $fillable = ['name'];

    public function tasks()
    {
        return $this->hasMany(Task::class, 'state_id');
    }
}
