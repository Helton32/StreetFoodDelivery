@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Historique des Commandes</h1>

    @if($orders->isEmpty())
        <div class="alert alert-info">
            Vous n'avez pas encore passé de commandes.
        </div>
    @else
        <div class="list-group">
            @foreach($orders as $order)
                <div class="list-group-item">
                    <h5>Commande #{{ $order->id }} - {{ $order->created_at->format('d/m/Y H:i') }}</h5>
                    <p><strong>Montant Total :</strong> {{ number_format($order->total_price / 100, 2) }} €</p>

                    <ul class="list-unstyled">
                        @foreach($order->items as $item)
                            <li>
                                - {{ $item->dish->name }} (x{{ $item->quantity }}) : 
                                {{ number_format($item->dish->price * $item->quantity / 100, 2) }} €
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary btn-sm mt-2">
                        Voir les détails
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
