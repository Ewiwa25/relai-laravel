<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckItem extends Model
{
    public $timestamps = false;
    protected $fillable = ['post_id', 'label', 'is_checked'];
    protected $casts = ['is_checked' => 'boolean'];
}
