<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    public $timestamps = false;
    protected $fillable = ['classroom_id', 'hari', 'mapel', 'guru', 'mulai', 'selesai', 'ruang'];
}
