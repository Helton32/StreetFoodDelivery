@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-semibold mb-6">Page de paiement</h1>

    <!-- Récapitulatif du panier -->
    <div class="mb-6">
        <h2 class="text-xl font-semibold mb-4">Récapitulatif de votre commande</h2>
        @if(session()->has('cart') && count(session()->get('cart')) > 0)
            <table class="table-auto w-full border-collapse">
                <thead>
                    <tr>
                        <th class="text-left px-4 py-2">Produit</th>
                        <th class="text-left px-4 py-2">Quantité</th>
                        <th class="text-left px-4 py-2">Prix Unitaire</th>
                        <th class="text-left px-4 py-2">Prix Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalAmount = 0; @endphp
                    @foreach(session()->get('cart') as $item)
                        <tr class="border-b">
                            <td class="px-4 py-2 flex items-center">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded mr-4">
                                <span>{{ $item['name'] }}</span>
                            </td>
                            <td class="px-4 py-2">{{ $item['quantity'] }}</td>
                            <td class="px-4 py-2">{{ number_format($item['price'], 2) }} €</td>
                            <td class="px-4 py-2">{{ number_format($item['price'] * $item['quantity'], 2) }} €</td>
                        </tr>
                        @php $totalAmount += $item['price'] * $item['quantity']; @endphp
                    @endforeach
                </tbody>
            </table>

            <!-- Montant Total -->
            <div class="text-right mt-4 font-semibold">
                <p><strong>Total : {{ number_format($totalAmount, 2) }} €</strong></p>
            </div>
        @else
            <p>Votre panier est vide.</p>
        @endif
    </div>

    <!-- Formulaire de paiement -->
    @if(session()->has('cart') && count(session()->get('cart')) > 0)
        <form action="{{ route('payment.checkout') }}" method="POST">
            @csrf
            <button id="checkout-button" class="btn bg-green-500 hover:bg-green-700 text-white py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-opacity-75">Payer maintenant</button>
        </form>
    @endif
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
    var stripe = Stripe("{{ env('STRIPE_KEY') }}");
    var checkoutButton = document.getElementById("checkout-button");

    checkoutButton.addEventListener("click", function () {
        // Assurez-vous que $session existe et contient l'ID
        stripe.redirectToCheckout({ sessionId: "{{ $session->id }}" })
            .then(function (result) {
                if (result.error) {
                    alert(result.error.message);
                }
            });
    });
</script>
@endsection
