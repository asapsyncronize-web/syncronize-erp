<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MlAccount extends Model
{
    protected $fillable = [
        'user_id',
        'nickname',
        'access_token',
        'refresh_token',
        'expires_at',
    ];
}