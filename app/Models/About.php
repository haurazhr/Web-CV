<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class About extends Model
{
  protected $fillable = [
    'title',
    'description',
    'point_1',
    'point_2',
    'point_3',
    'photo'
  ];
}
