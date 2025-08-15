<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';
    public $timestamps = false;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'state_id'
    ];

    public function assignees()
    {
        return $this->belongsToMany(User::class, 'task_assignments', 'task_id', 'user_id');
    }

    public function state()
    {
        return $this->belongsTo(TaskState::class, 'state_id');
    }
}
