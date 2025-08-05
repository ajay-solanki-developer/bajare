<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsersDetail extends Model
{
    protected $fillable = [
        'name',
        'number',
        'taluko',
        'district',
        'village',
        'password',
        'token',
        'fcmtoken',
        'image',
        'post_limit',
        'post_count',
        'otp',
        'otp_expires_at'
    ];
}
