<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FriendLink extends Model
{
    protected $table = 'friend_links';

    protected $fillable = ['name', 'url', 'logo', 'sort_order', 'status'];
}
