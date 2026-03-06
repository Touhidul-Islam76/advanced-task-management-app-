<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskAssignment extends Model
{
    protected $fillable = ['task_id', 'assignee_type', 'assignee_id', 'assignee_by', 'assigned_at'];
    protected $casts =['assigned_at'];

    public function task(){
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function assigneeUser(){
        return $this->belongsTo(User::class, 'assignee_id')->where('assignee_type', 'user');
    }
    public function assigneeGroup(){
        return $this->belongsTo(Group::class, 'assignee_id')->where('assignee_type', 'group');
    }
    public function assignBy(){
        return $this->belongsTo(User::class, 'assignee_by');
    }
}
