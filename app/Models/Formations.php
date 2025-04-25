<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formations extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image_url',
        'price',
        'slug',
    ];
}

