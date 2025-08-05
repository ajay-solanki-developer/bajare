<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppUser extends Model
{
    use HasFactory;

    protected $table = 'app_users'; // Table name (plural)

    protected $fillable = [
        'name',
        'password',
        'number',
        'district',
        'taluko',
        'village',
        'token',
        'push_token',
        'image',
        'post_limit',
        'post_count',
        'otp',
        'otp_expires_at',
        'ip_address',
        'user_agent'
    ];
}
