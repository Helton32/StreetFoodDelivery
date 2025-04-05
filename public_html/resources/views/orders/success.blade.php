@extends('layouts.main')

@section('content')
<div class="container mx-auto py-12">
    <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="p-8">
            <div class="flex justify-center mb-8">
                <div class="rounded-full bg-green-100 p-6">
                    <i class="fas fa-check-circle text-5xl text-green-500"></i>
                </div>
            </div>
            
            <h1 class="text-3xl font-bold text-center text-gray-800 dark:text-white mb-6">Commande Confirmée!</h1>
            <p class="text-center text-gray-600 dark:text-gray-300 mb-8">
                Merci pour votre commande. Votre paiement a été traité avec succès!
            </p>
            
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Détails de la commande</h2>
                
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Numéro de commande</p>
                        <p class="font-medium text-gray-800 dark:text-white">{{ substr($order->session_id, 0, 8) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Date</p>
                        <p class="font-medium text-gray-800 dark:text-white">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Montant total</p>
                        <p class="font-medium text-gray-800 dark:text-white">{{ number_format($order->amount_total, 2) }} €</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Statut du paiement</p>
                        <p class="font-medium text-green-500">Payé</p>
                    </div>
                </div>
                
                @php
                    $cartDetails = json_decode($order->cart_details, true);
                    $clientDetails = isset($order->client_details) ? json_decode($order->client_details, true) : null;
                @endphp
                
                @if($clientDetails)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">Informations de livraison</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nom complet</p>
                            <p class="font-medium text-gray-800 dark:text-white">{{ $clientDetails['first_name'] }} {{ $clientDetails['last_name'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Adresse</p>
                            <p class="font-medium text-gray-800 dark:text-white">{{ $clientDetails['address'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Téléphone</p>
                            <p class="font-medium text-gray-800 dark:text-white">{{ $clientDetails['phone_number'] }}</p>
                        </div>
                    </div>
                </div>
                @endif
                
                @if($cartDetails && count($cartDetails) > 0)
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">Articles commandés</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Produit</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Quantité</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Prix</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($cartDetails as $item)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0">
                                                <img class="h-10 w-10 rounded-md object-cover" src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $item['name'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-white">{{ $item['quantity'] }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-white">{{ number_format($item['price'], 2) }} €</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ number_format($item['price'] * $item['quantity'], 2) }} €</div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
            
            <div class="text-center space-y-4">
                <p class="text-gray-600 dark:text-gray-300">
                    Une confirmation a été envoyée à votre adresse email. Vous pouvez suivre l'état de votre commande dans l'historique des commandes.
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-orange-500 border border-transparent rounded-md shadow-sm hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                        <i class="fas fa-home mr-2"></i> Retour à l'accueil
                    </a>
                    <a href="{{ route('orders.history') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                        <i class="fas fa-history mr-2"></i> Historique des commandes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
