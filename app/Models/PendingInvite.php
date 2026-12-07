<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingInvite extends Model
{
    public $timestamps = false;
    protected $fillable = ['classroom_id', 'email', 'role'];
}
