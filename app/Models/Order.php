<?php

namespace App\Models;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'address',
        'phone_number',
        'total_price',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];


    public function items()
{
    return $this->hasMany(OrderItem::class);
}

}
