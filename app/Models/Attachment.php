<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    public $timestamps = false;
    protected $fillable = ['attachable_type', 'attachable_id', 'name', 'kind', 'size_label', 'file_path'];
}
