@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Votre Panier</h1>
    @if ($cart && count($cart) > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Plat</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                    <th>Total</th>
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
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ number_format($item['price'], 2) }} €</td>
                        <td>{{ number_format($itemTotal, 2) }} €</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Récapitulatif de la commande -->
        <div class="card mt-4">
            <div class="card-body">
                <h4 class="card-title">Récapitulatif de la commande</h4>
                <p>Total des articles : <strong>{{ $totalQuantity }}</strong></p>
                <p>Montant total : <strong>{{ number_format($totalPrice, 2) }} €</strong></p>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="d-flex justify-content-between mt-4">
            <!-- Bouton Valider la commande -->
            <form method="POST" action="{{ route('payment.checkout') }}">
                <input type="hidden" name="montant" value="{{ $totalPrice }}">
                @csrf
                <button class="btn btn-success">Valider la commande</button>
            </form>
        </div>
    @else
        <p>Votre panier est vide.</p>
    @endif
</div>
@endsection
