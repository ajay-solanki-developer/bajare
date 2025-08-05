<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostDetails extends Model
{
    use HasFactory;

    protected $table = 'post_detalis'; // Explicitly point to post_detalis table

    protected $fillable = [
        'category_name',
        'category_id',
        'subcategory_name',
        'subcategory_id',
        'dist',
        'dist_id',
        'taluko',
        'taluka_id',
        'village',
        'post_title',
        'post_description',
        'amount',
        'app_users_id',
        'user_image',
        'is_favorite',
        'image',
    ];
}
