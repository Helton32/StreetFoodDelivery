<?php

namespace App\Models;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'user_id',
        'customer_email',
        'first_name',
        'last_name', 
        'address',
        'phone_number',
        'amount_total',
        'payment_status',
        'cart_details',
        'client_details',
        'notified',
        'status'
    ];

    protected $casts = [
        'amount_total' => 'decimal:2',
        'notified' => 'boolean',
    ];

    // Un order possède plusieurs items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    // Un order est lié à plusieurs dishes
    public function dishes()
    {
        return $this->belongsToMany(Dish::class, 'order_items')
                    ->withPivot('quantity', 'price');
    }
    
    // Scope: Commandes payées
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }
    
    // Scope: Commandes en attente
    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }
    
    // Scope: Nouvelles commandes
    public function scopeNew($query)
    {
        return $query->where('notified', false);
    }
    
    // Calculer le nombre d'articles total dans la commande
    public function getTotalItemsAttribute()
    {
        $totalItems = 0;
        $cartDetails = json_decode($this->cart_details, true);
        
        if ($cartDetails) {
            foreach ($cartDetails as $item) {
                $totalItems += $item['quantity'];
            }
        }
        
        return $totalItems;
    }
    
    // Récupérer les informations du client
    public function getClientAttribute()
    {
        return json_decode($this->client_details, true);
    }
    
    // Récupérer les détails du panier
    public function getItemsAttribute()
    {
        return json_decode($this->cart_details, true);
    }
}
