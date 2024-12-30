@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-semibold text-center mb-6">Page de Paiement</h1>

    <!-- Récapitulatif de la commande -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold mb-4">Récapitulatif de votre commande</h2>
        @if(session()->has('cart') && count(session()->get('cart')) > 0)
            <table class="min-w-full table-auto border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="py-2 px-4 border border-gray-300">Image</th>
                        <th class="py-2 px-4 border border-gray-300">Produit</th>
                        <th class="py-2 px-4 border border-gray-300">Quantité</th>
                        <th class="py-2 px-4 border border-gray-300">Prix Unitaire</th>
                        <th class="py-2 px-4 border border-gray-300">Prix Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalAmount = 0;
                    @endphp
                    @foreach(session()->get('cart') as $item)
                        @php
                            $itemTotal = $item['price'] * $item['quantity'];
                            $totalAmount += $itemTotal;
                        @endphp
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2 px-4">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-24 h-24 object-cover rounded-lg">
                            </td>
                            <td class="py-2 px-4 text-gray-700">{{ $item['name'] }}</td>
                            <td class="py-2 px-4 text-gray-700">{{ $item['quantity'] }}</td>
                            <td class="py-2 px-4 text-gray-700">{{ number_format($item['price'], 2) }} €</td>
                            <td class="py-2 px-4 text-gray-700">{{ number_format($itemTotal, 2) }} €</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Total de la commande -->
            <div class="flex justify-end mt-4">
                <p class="text-xl font-semibold">Total : <strong>{{ number_format($totalAmount, 2) }} €</strong></p>
            </div>
        @else
            <p class="text-center">Votre panier est vide.</p>
        @endif
    </div>

    <!-- Formulaire de paiement -->
    <form action="{{ route('payment.checkout') }}" method="POST" class="bg-white shadow-lg rounded-lg p-6 space-y-4">
        @csrf
        <h4 class="text-2xl font-semibold">Informations du Client</h4>

        <div class="mb-4">
            <label for="first_name" class="block text-lg font-medium text-gray-700">Prénom</label>
            <input type="text" id="first_name" name="first_name" class="mt-1 block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div class="mb-4">
            <label for="last_name" class="block text-lg font-medium text-gray-700">Nom</label>
            <input type="text" id="last_name" name="last_name" class="mt-1 block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div class="mb-4">
            <label for="address" class="block text-lg font-medium text-gray-700">Adresse</label>
            <input type="text" id="address" name="address" class="mt-1 block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div class="mb-4">
            <label for="phone_number" class="block text-lg font-medium text-gray-700">Numéro de téléphone</label>
            <input type="text" id="phone_number" name="phone_number" class="mt-1 block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <!-- Bouton de paiement Stripe -->
        <div class="flex justify-center">
            <button id="checkout-button" class="w-full bg-green-500 hover:bg-green-600 text-white py-3 px-6 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400 transition duration-200">Passer à l'étape de paiement</button>
        </div>
    </form>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
    var stripe = Stripe("{{ env('STRIPE_KEY') }}");
    var checkoutButton = document.getElementById("checkout-button");

    checkoutButton.addEventListener("click", function (event) {
        event.preventDefault();
        
        // Redirige vers Stripe Checkout avec la session ID
        stripe.redirectToCheckout({ sessionId: "{{ $session->id }}" })
            .then(function (result) {
                if (result.error) {
                    alert(result.error.message);
                }
            });
    });
</script>
@endsection
