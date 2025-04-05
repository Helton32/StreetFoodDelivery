@extends('layouts.main')

@section('content')
<div class="container mx-auto py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Gestion des Commandes</h1>
        <div class="relative" id="notification-badge">
            <!-- Badge de notification -->
        </div>
    </div>
    
    <!-- Filtres -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <div>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Filtrer les commandes</h2>
                <div class="flex flex-wrap gap-2">
                    <button data-filter="all" class="filter-btn px-4 py-2 bg-orange-500 text-white rounded-full hover:bg-orange-600 transition">
                        Toutes
                    </button>
                    <button data-filter="pending" class="filter-btn px-4 py-2 bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded-full hover:bg-orange-500 hover:text-white transition">
                        En attente
                    </button>
                    <button data-filter="paid" class="filter-btn px-4 py-2 bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded-full hover:bg-orange-500 hover:text-white transition">
                        Payées
                    </button>
                    <button data-filter="new" class="filter-btn px-4 py-2 bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded-full hover:bg-orange-500 hover:text-white transition">
                        Nouvelles
                    </button>
                </div>
            </div>
            <div>
                <div class="relative">
                    <input type="text" id="search-orders" placeholder="Rechercher..." 
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @if(count($orders) > 0)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" id="orders-table">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider cursor-pointer" data-sort="id">
                                ID <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider cursor-pointer" data-sort="date">
                                Date <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Client
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider cursor-pointer" data-sort="amount">
                                Montant <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Statut
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($orders as $order)
                            @php
                                $clientDetails = json_decode($order->client_details ?? '{}', true);
                            @endphp
                            <tr class="order-row hover:bg-gray-50 dark:hover:bg-gray-700 transition {{ $order->notified ? '' : 'bg-yellow-50 dark:bg-yellow-900' }} {{ $order->payment_status }}" data-id="{{ $order->id }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        #{{ substr($order->session_id, 0, 8) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-700 dark:text-gray-300">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $order->created_at->diffForHumans() }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $clientDetails['first_name'] ?? '' }} {{ $clientDetails['last_name'] ?? '' }}
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $clientDetails['phone_number'] ?? '' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ number_format($order->amount_total, 2) }} €
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        @php
                                            $cartDetails = json_decode($order->cart_details ?? '[]', true);
                                            $itemCount = 0;
                                            foreach ($cartDetails as $item) {
                                                $itemCount += $item['quantity'];
                                            }
                                        @endphp
                                        {{ $itemCount }} articles
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $order->payment_status == 'paid' ? 'Payée' : 'En attente' }}
                                    </span>
                                    <div class="mt-1">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $order->status == 'delivered' ? 'bg-blue-100 text-blue-800' : 
                                               ($order->status == 'processing' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800') }}">
                                            {{ $order->status == 'delivered' ? 'Livrée' : 
                                               ($order->status == 'processing' ? 'En préparation' : 'À traiter') }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('orders.show', $order->id) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 transition">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="update-status-btn text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 transition" data-id="{{ $order->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-12 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-receipt text-6xl text-gray-300 dark:text-gray-600 mb-6"></i>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Aucune commande trouvée</h2>
                <p class="text-gray-600 dark:text-gray-400">Aucune commande n'est disponible pour le moment.</p>
            </div>
        </div>
    @endif
    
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
            
            <form id="update-status-form">
                @csrf
                <input type="hidden" id="order-id" name="order_id">
                
                <div class="mb-4">
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Statut de la commande</label>
                    <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                        <option value="pending">À traiter</option>
                        <option value="processing">En préparation</option>
                        <option value="delivered">Livrée</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label for="payment_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Statut du paiement</label>
                    <select id="payment_status" name="payment_status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                        <option value="pending">En attente</option>
                        <option value="paid">Payé</option>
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
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filtrage des commandes
        const filterButtons = document.querySelectorAll('.filter-btn');
        const orderRows = document.querySelectorAll('.order-row');
        
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Réinitialiser tous les boutons
                filterButtons.forEach(btn => {
                    btn.classList.remove('bg-orange-500', 'text-white');
                    btn.classList.add('bg-gray-200', 'text-gray-700', 'dark:bg-gray-700', 'dark:text-gray-300');
                });
                
                // Activer le bouton cliqué
                this.classList.remove('bg-gray-200', 'text-gray-700', 'dark:bg-gray-700', 'dark:text-gray-300');
                this.classList.add('bg-orange-500', 'text-white');
                
                // Filtrer les commandes
                const filter = this.getAttribute('data-filter');
                
                orderRows.forEach(row => {
                    if (filter === 'all') {
                        row.classList.remove('hidden');
                    } else if (filter === 'new' && !row.classList.contains('bg-yellow-50') && !row.classList.contains('dark:bg-yellow-900')) {
                        row.classList.add('hidden');
                    } else if (filter === 'paid' && !row.classList.contains('paid')) {
                        row.classList.add('hidden');
                    } else if (filter === 'pending' && !row.classList.contains('pending')) {
                        row.classList.add('hidden');
                    } else {
                        row.classList.remove('hidden');
                    }
                });
            });
        });
        
        // Recherche
        const searchInput = document.getElementById('search-orders');
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            orderRows.forEach(row => {
                const rowText = row.textContent.toLowerCase();
                if (rowText.includes(searchTerm)) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        });
        
        // Tri des colonnes
        const sortableHeaders = document.querySelectorAll('th[data-sort]');
        let currentSort = { column: 'date', direction: 'desc' };
        
        sortableHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const column = this.getAttribute('data-sort');
                
                // Changer la direction si on clique sur la même colonne
                if (column === currentSort.column) {
                    currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
                } else {
                    currentSort = { column, direction: 'asc' };
                }
                
                // Trier les lignes
                const tbody = document.querySelector('#orders-table tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));
                
                rows.sort((a, b) => {
                    let valueA, valueB;
                    
                    if (column === 'id') {
                        valueA = a.querySelector('td:nth-child(1)').textContent.trim();
                        valueB = b.querySelector('td:nth-child(1)').textContent.trim();
                    } else if (column === 'date') {
                        valueA = new Date(a.querySelector('td:nth-child(2)').querySelector('div').textContent.trim());
                        valueB = new Date(b.querySelector('td:nth-child(2)').querySelector('div').textContent.trim());
                    } else if (column === 'amount') {
                        valueA = parseFloat(a.querySelector('td:nth-child(4)').querySelector('div').textContent.trim().replace('€', '').replace(',', '.'));
                        valueB = parseFloat(b.querySelector('td:nth-child(4)').querySelector('div').textContent.trim().replace('€', '').replace(',', '.'));
                    }
                    
                    if (currentSort.direction === 'asc') {
                        return valueA > valueB ? 1 : -1;
                    } else {
                        return valueA < valueB ? 1 : -1;
                    }
                });
                
                // Réorganiser les lignes
                rows.forEach(row => tbody.appendChild(row));
            });
        });
        
        // Gestion du modal
        const modal = document.getElementById('update-status-modal');
        const updateButtons = document.querySelectorAll('.update-status-btn');
        const closeModalButton = document.getElementById('close-modal');
        const cancelButton = document.getElementById('cancel-update');
        const updateForm = document.getElementById('update-status-form');
        const orderIdInput = document.getElementById('order-id');
        const statusSelect = document.getElementById('status');
        const paymentStatusSelect = document.getElementById('payment_status');
        
        updateButtons.forEach(button => {
            button.addEventListener('click', function() {
                const orderId = this.getAttribute('data-id');
                orderIdInput.value = orderId;
                
                // Trouver la ligne correspondante et pré-remplir les sélecteurs
                const orderRow = document.querySelector(`.order-row[data-id="${orderId}"]`);
                const statusText = orderRow.querySelector('td:nth-child(5) .mt-1 span').textContent.trim();
                const paymentStatusText = orderRow.querySelector('td:nth-child(5) span:first-child').textContent.trim();
                
                // Définir les valeurs des sélecteurs
                if (statusText.includes('Livrée')) {
                    statusSelect.value = 'delivered';
                } else if (statusText.includes('En préparation')) {
                    statusSelect.value = 'processing';
                } else {
                    statusSelect.value = 'pending';
                }
                
                paymentStatusSelect.value = paymentStatusText.includes('Payée') ? 'paid' : 'pending';
                
                // Afficher le modal
                modal.classList.remove('hidden');
            });
        });
        
        // Fermer le modal
        function closeModal() {
            modal.classList.add('hidden');
        }
        
        closeModalButton.addEventListener('click', closeModal);
        cancelButton.addEventListener('click', closeModal);
        
        // Soumission du formulaire
        updateForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            try {
                const response = await fetch('/orders/update-status', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        // Mettre à jour l'interface
                        location.reload();
                    }
                }
            } catch (error) {
                console.error('Erreur lors de la mise à jour:', error);
            }
            
            closeModal();
        });
        
        // Vérification des nouvelles commandes
        function checkNewOrders() {
            fetch('/orders/refresh')
                .then(response => response.json())
                .then(data => {
                    if (data.newOrders) {
                        const badge = document.getElementById('notification-badge');
                        badge.innerHTML = `
                            <div class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold">
                                ${data.count}
                            </div>
                            <button id="refresh-orders" class="px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600 transition flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i> Rafraîchir
                            </button>
                        `;
                        
                        document.getElementById('refresh-orders').addEventListener('click', function() {
                            location.reload();
                        });
                    }
                });
        }
        
        // Vérifier les nouvelles commandes toutes les 30 secondes
        setInterval(checkNewOrders, 30000);
        checkNewOrders(); // Vérifier au chargement
        
        // Marquer les commandes comme vues lorsqu'elles sont affichées
        if (document.querySelectorAll('.order-row:not(.hidden)').length > 0) {
            fetch('/orders/mark-viewed', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
        }
    });
</script>
@endpush
@endsection
