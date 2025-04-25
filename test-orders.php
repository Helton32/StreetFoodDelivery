<?php

require 'vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Tester la création d'une commande sans session_id
$order = App\Models\Order::create([
    'user_id' => 1,
    'first_name' => 'Test',
    'last_name' => 'User',
    'address' => 'Test Address',
    'phone_number' => '123456789',
    'amount_total' => 24.99,
    'payment_status' => 'pending',
    'status' => 'pending',
    'cart_details' => json_encode(['test' => 'product']),
    'client_details' => json_encode(['first_name' => 'Test']),
    'notified' => false
]);

echo "Commande créée avec ID: " . $order->id . PHP_EOL;
echo "Est-ce que session_id est NULL ? " . (is_null($order->session_id) ? "Oui" : "Non") . PHP_EOL;

// Mettre à jour la commande avec un session_id
$order->update(['session_id' => 'test_session_' . time()]);
echo "Commande mise à jour avec session_id: " . $order->session_id . PHP_EOL;

// Afficher tous les champs de la commande
echo "Détails de la commande : " . PHP_EOL;
print_r($order->toArray());
