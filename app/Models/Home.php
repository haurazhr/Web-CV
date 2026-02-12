<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Home extends Model
{
    protected $fillable = [
        'badge',
        'name',
        'subtitle',
        'profile_image',
        'cv_file'
    ];
}
