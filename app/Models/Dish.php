<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dish extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'image', 'category_id'];
  
    // Un plat appartient à une catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
