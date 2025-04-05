<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StripeSession extends Model
{
    use HasFactory;

    protected $fillable = ['session_id', 'amount_total', 'cart_details', 'client_details','payment_status'];

    protected $casts = [
        'cart_details' => 'array',  // Convertit JSON -> Tableau automatiquement
        'client_details' => 'array',
    ];
}