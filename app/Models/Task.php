<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'Created_by',
        'Assigned_to',
        'title',
        'description',
        'status',
    ];

    public function createdBy(){
        return $this->belongsTo(User::class, 'Created_by');
    }

    public function assignedTo(){
        return $this->belongsTo(User::class, 'Assigned_to');
    }
}
