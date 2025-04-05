<?php

namespace App\Models;

use App\Models\Dish;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // Une catégorie peut avoir plusieurs plats
    public function dishes()
    {
        return $this->hasMany(Dish::class);
    }
}
