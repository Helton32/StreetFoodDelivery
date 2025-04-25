<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $table = 'dishes'; // Conserve la table existante pour éviter de créer une nouvelle migration

    protected $fillable = ['name', 'description', 'price', 'image', 'category_id', 'duration', 'is_formation'];
  
    // Un service appartient à une catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Afficher le prix formaté
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2, ',', ' ') . ' €';
    }

    // Les services qui sont des formations
    public function scopeFormations($query)
    {
        return $query->where('is_formation', true);
    }

    // Les services qui ne sont pas des formations
    public function scopeBeautyServices($query)
    {
        return $query->where('is_formation', false);
    }
}
