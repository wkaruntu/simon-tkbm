<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $fillable = [
        'worker_id',
        'worker_name',
        'start_date',
        'end_date',
        'photo_url',
        'timestamp',
        'status',
        'machine_id',
    ];
}
