<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class GroupsUser extends Pivot
{
    protected $table = 'groups_user';

    protected $fillable = ['group_id', 'user_id'];
}
