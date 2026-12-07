<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupMember extends Model
{
    public $timestamps = false;
    protected $fillable = ['task_id', 'member_name'];
}
