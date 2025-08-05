<?php

// app/Models/TamariPostUmero.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TamariPostUmero extends Model
{
    protected $table = 'tamari_post_umero';

    protected $fillable = ['category', 'subcategory'];

    protected $casts = [
        'subcategory' => 'array',
    ];
}
