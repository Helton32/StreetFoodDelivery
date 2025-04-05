@extends('layouts.main')

@section('content')
<div class="container mx-auto py-8">
    <div class="mb-6 flex items-center">
        <a href="{{ url()->previous() }}" class="flex items-center text-orange-500 hover:text-orange-600 transition">
            <i class="fas fa-chevron-left mr-2"></i>
            <span>Retour</span>
        </a>
    </div>
    
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="p-6 md:p-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                        Commande #{{ substr($order->session_id, 0, 8) }}
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        {{ $order->created_at->format('d/m/Y H:i') }} ({{ $order->created_at->diffForHumans() }})
                    </p>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="flex space-x-2">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                            {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $order->payment_status == 'paid' ? 'Payée' : 'En attente' }}
                        </span>
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                            {{ $order->status == 'delivered' ? 'bg-blue-100 text-blue-800' : 
                               ($order->status == 'processing' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ $order->status == 'delivered' ? 'Livrée' : 
                               ($order->status == 'processing' ? 'En préparation' : 'À traiter') }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Informations client</h2>
                    <ul class="space-y-2">
                        <li class="flex">
                            <span class="font-medium text-gray-600 dark:text-gray-300 w-28">Nom:</span>
                            <span class="text-gray-800 dark:text-white">{{ $order->first_name }} {{ $order->last_name }}</span>
                        </li>
                        <li class="flex">
                            <span class="font-medium text-gray-600 dark:text-gray-300 w-28">Téléphone:</span>
                            <span class="text-gray-800 dark:text-white">{{ $order->phone_number }}</span>
                        </li>
                        <li class="flex">
                            <span class="font-medium text-gray-600 dark:text-gray-300 w-28">Adresse:</span>
                            <span class="text-gray-800 dark:text-white">{{ $order->address }}</span>
                        </li>
                        @if($order->customer_email)
                        <li class="flex">
                            <span class="font-medium text-gray-600 dark:text-gray-300 w-28">Email:</span>
                            <span class="text-gray-800 dark:text-white">{{ $order->customer_email }}</span>
                        </li>
                        @endif
                    </ul>
                </div>
                
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Détails du paiement</h2>
                    <ul class="space-y-2">
                        <li class="flex">
                            <span class="font-medium text-gray-600 dark:text-gray-300 w-28">Montant:</span>
                            <span class="text-gray-800 dark:text-white">{{ number_format($order->amount_total, 2) }} €</span>
                        </li>
                        <li class="flex">
                            <span class="font-medium text-gray-600 dark:text-gray-300 w-28">Statut:</span>
                            <span class="text-gray-800 dark:text-white">{{ $order->payment_status == 'paid' ? 'Payé' : 'En attente' }}</span>
                        </li>
                        <li class="flex">
                            <span class="font-medium text-gray-600 dark:text-gray-300 w-28">Session ID:</span>
                            <span class="text-gray-800 dark:text-white truncate w-32">{{ $order->session_id }}</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Livraison</h2>
                    <ul class="space-y-2">
                        <li class="flex">
                            <span class="font-medium text-gray-600 dark:text-gray-300 w-28">Statut:</span>
                            <span class="text-gray-800 dark:text-white">
                                {{ $order->status == 'delivered' ? 'Livrée' : 
                                   ($order->status == 'processing' ? 'En préparation' : 'À traiter') }}
                            </span>
                        </li>
                        <li class="flex">
                            <span class="font-medium text-gray-600 dark:text-gray-300 w-28">Adresse:</span>
                            <span class="text-gray-800 dark:text-white">{{ $clientDetails['address'] ?? '' }}</span>
                        </li>
                        <li class="flex">
                            <span class="font-medium text-gray-600 dark:text-gray-300 w-28">Frais:</span>
                            <span class="text-gray-800 dark:text-white">2.99 €</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Articles commandés -->
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Articles commandés</h2>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Produit
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Prix unitaire
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Quantité
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Total
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @php
                                $cartDetails = json_decode($order->cart_details, true);
                                $subtotal = 0;
                                $totalItems = 0;
                            @endphp
                            
                            @foreach($cartDetails as $item)
                                @php
                                    $itemTotal = $item['price'] * $item['quantity'];
                                    $subtotal += $itemTotal;
                                    $totalItems += $item['quantity'];
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-12 w-12 flex-shrink-0">
                                                <img class="h-12 w-12 rounded-md object-cover" src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $item['name'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-white">{{ number_format($item['price'], 2) }} €</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-white">{{ $item['quantity'] }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ number_format($itemTotal, 2) }} €</div>
                                    </td>
                                </tr>
                            @endforeach
                            
                            <!-- Livraison -->
                            <tr class="bg-gray-50 dark:bg-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">Frais de livraison</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-white">2.99 €</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-white">1</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">2.99 €</div>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-100 dark:bg-gray-600">
                                <td colspan="2" class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white">Total ({{ $totalItems }} articles)</div>
                                </td>
                                <td colspan="2" class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-lg font-bold text-orange-500">{{ number_format($order->amount_total, 2) }} €</div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            @if(auth()->user() && auth()->user()->is_admin)
                <div class="mt-8 flex justify-end">
                    <div class="inline-flex rounded-md shadow-sm">
                        <button id="update-status-btn" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-orange-500 border border-transparent rounded-md hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                            <i class="fas fa-edit mr-2"></i> Mettre à jour le statut
                        </button>
                    </div>
                </div>
                
                <!-- Modal pour mettre à jour le statut -->
                <div id="update-status-modal" class="fixed inset-0 flex items-center justify-center z-50 hidden">
                    <div class="fixed inset-0 bg-black opacity-50"></div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl z-10 p-6 max-w-md w-full">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Mettre à jour le statut</h3>
                            <button id="close-modal" class="text-gray-500 hover:text-gray-700 dark:text-gray-300 dark:hover:text-gray-100">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        
                        <form id="update-status-form" action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Statut de la commande</label>
                                <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>À traiter</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>En préparation</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Livrée</option>
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label for="payment_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Statut du paiement</label>
                                <select id="payment_status" name="payment_status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                                    <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Payé</option>
                                </select>
                            </div>
                            
                            <div class="flex justify-end space-x-2">
                                <button type="button" id="cancel-update" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                                    Annuler
                                </button>
                                <button type="submit" class="px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600 transition">
                                    Mettre à jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
@if(auth()->user() && auth()->user()->is_admin)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion du modal
        const modal = document.getElementById('update-status-modal');
        const updateButton = document.getElementById('update-status-btn');
        const closeModalButton = document.getElementById('close-modal');
        const cancelButton = document.getElementById('cancel-update');
        
        // Ouvrir le modal
        updateButton.addEventListener('click', function() {
            modal.classList.remove('hidden');
        });
        
        // Fermer le modal
        function closeModal() {
            modal.classList.add('hidden');
        }
        
        closeModalButton.addEventListener('click', closeModal);
        cancelButton.addEventListener('click', closeModal);
    });
</script>
@endif
@endpush
@endsection
