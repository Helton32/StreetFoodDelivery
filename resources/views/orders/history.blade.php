@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6">Historique des commandes</h1>

    @if($orders->isEmpty())
        <p class="text-gray-500">Vous n'avez pas encore passé de commande.</p>
    @else
        @foreach($orders as $order)
            <div class="bg-white shadow-lg rounded-lg p-6 mb-6">
                <h2 class="text-lg font-semibold mb-2">Commande #{{ $order->id }} ({{ $order->created_at->format('d/m/Y') }})</h2>
                <p class="text-gray-700">Total : {{ number_format($order->total_price, 2) }} €</p>
                <ul class="mt-4">
                    @foreach($order->items as $item)
                        <li class="flex justify-between">
                            <span>{{ $item->dish->name }} x {{ $item->quantity }}</span>
                            <span>{{ number_format($item->price * $item->quantity, 2) }} €</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    @endif
</div>
@endsection
