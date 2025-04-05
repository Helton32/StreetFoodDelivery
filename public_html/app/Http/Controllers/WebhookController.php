<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;
use App\Models\Order;

class WebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = env('STRIPE_WEBHOOK_SECRET'); // Clé secrète du webhook

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\Exception $e) {
            Log::error('Webhook signature verification failed: ' . $e->getMessage());
            return response()->json(['error' => 'Webhook signature verification failed.'], 400);
        }

        // Vérifie si l'événement est un paiement réussi
        if ($event->type === 'checkout.session.completed') {
            $this->handleCheckoutSessionCompleted($event->data->object);
        }

        return response()->json(['status' => 'success']);
    }

    private function handleCheckoutSessionCompleted($session)
{
    // Vérifier si une commande existe déjà pour cette session_id
    $order = Order::where('session_id', $session->id)->first();

    if (!$order) {
        // Créer une nouvelle commande si nécessaire
        $order = new Order();
        $order->session_id = $session->id;
        $order->customer_email = $session->customer_details->email ?? null;
        $order->first_name = $session->metadata->first_name ?? 'Non spécifié';
        $order->last_name = $session->metadata->last_name ?? 'Non spécifié';
        $order->address = $session->metadata->address ?? 'Non spécifié';
        $order->phone_number = $session->metadata->phone_number ?? 'Non spécifié';
        $order->amount_total = ($session->amount_total / 100); // Convertir en euros
        $order->payment_status = $session->payment_status;
        $order->cart_details = json_encode($session->metadata->cart_details ?? []);
        $order->save();
    }

    // Ici, la commande est désormais enregistrée et associée à la session Stripe.
}

}
