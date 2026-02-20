<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserBadge extends Model
{
    protected $fillable = [
        'badge_id',
        'user_id',
        'is_active',
    ];
}
