<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Taluka extends Model
{
    protected $fillable = ['name', 'd_id'];

    public function district()
    {
        return $this->belongsTo(District::class, 'd_id');
    }
}
