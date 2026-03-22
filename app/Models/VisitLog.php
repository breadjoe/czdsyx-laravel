<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'ip', 'path', 'method', 'user_agent', 'referer',
        'country', 'region', 'city', 'isp',
        'device', 'browser', 'os', 'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];
}
