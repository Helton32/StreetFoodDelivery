<?php

namespace App\Models;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id', 'customer_email', 'first_name', 'last_name', 
        'address', 'phone_number', 'amount_total', 'payment_status', 'cart_details'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
public function dishes()
{
    return $this->belongsToMany(Dish::class, 'order_dish')
                ->withPivot('quantity', 'price');
}

}
