@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-3xl font-semibold mb-6 text-gray-800">Votre Panier</h1>
    @if ($cart && count($cart) > 0)
        <!-- Tableau des produits du panier -->
        <div class="overflow-x-auto bg-white shadow-md rounded-lg p-4">
            <table class="min-w-full table-auto">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Image</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Plat</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Quantité</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Prix Unitaire</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalPrice = 0;
                        $totalQuantity = 0;
                    @endphp
                    @foreach ($cart as $item)
                        @php
                            $itemTotal = $item['price'] * $item['quantity'];
                            $totalPrice += $itemTotal;
                            $totalQuantity += $item['quantity'];
                        @endphp
                        <tr class="border-b">
                            <td class="px-4 py-2">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-24 h-24 object-cover rounded-lg">
                            </td>
                            <td class="px-4 py-2 text-gray-800">{{ $item['name'] }}</td>
                            <td class="px-4 py-2 text-gray-600">{{ $item['quantity'] }}</td>
                            <td class="px-4 py-2 text-gray-600">{{ number_format($item['price'], 2) }} €</td>
                            <td class="px-4 py-2 text-gray-600">{{ number_format($itemTotal, 2) }} €</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Récapitulatif de la commande -->
        <div class="bg-white shadow-md rounded-lg mt-6 p-4">
            <h4 class="text-xl font-semibold text-gray-800">Récapitulatif de la commande</h4>
            <div class="mt-4">
                <p class="text-gray-700">Total des articles : <strong>{{ $totalQuantity }}</strong></p>
                <p class="text-gray-700">Montant total : <strong>{{ number_format($totalPrice, 2) }} €</strong></p>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="flex justify-between mt-6">
            <!-- Bouton Valider la commande -->
            <form method="POST" action="{{ route('payment.checkout') }}">
                <input type="hidden" name="montant" value="{{ $totalPrice }}">
                @csrf
                <button class="bg-green-600 text-white px-6 py-3 rounded-lg shadow-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">Valider la commande</button>
            </form>
        </div>
    @else
        <p class="text-gray-600">Votre panier est vide.</p>
    @endif
</div>
@endsection
