@extends('layouts.main')

@section('content')
<div class="container mx-auto py-6">
    <!-- En-tête avec statistiques -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Tableau de bord des commandes</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Gérez et suivez les commandes de votre plateforme StreetFood Gourmet</p>
        </div>
        <div class="mt-4 lg:mt-0 relative flex items-center" id="notification-container">
            <!-- Emplacement pour les notifications -->
        </div>
    </div>
    
    <!-- Cartes de statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900 mr-4">
                    <i class="fas fa-shopping-bag text-blue-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Commandes totales</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white" id="total-orders">{{ $stats['totalOrders'] ?? count($orders) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 dark:bg-green-900 mr-4">
                    <i class="fas fa-check text-green-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Commandes payées</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white" id="paid-orders">{{ $stats['paidOrders'] ?? $orders->where('payment_status', 'paid')->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-orange-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 dark:bg-orange-900 mr-4">
                    <i class="fas fa-clock text-orange-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">En attente</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white" id="pending-orders">{{ $stats['pendingOrders'] ?? $orders->where('payment_status', 'pending')->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 dark:bg-purple-900 mr-4">
                    <i class="fas fa-euro-sign text-purple-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Revenu total</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white" id="total-revenue">
                        {{ $stats['totalRevenue'] ?? number_format($orders->where('payment_status', 'paid')->sum('amount_total'), 2) }} €
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filtres et Actions -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
            <!-- Filtres de gauche -->
            <div>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Filtrer les commandes</h2>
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
                    <button data-filter="processing" class="filter-btn px-4 py-2 bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded-full hover:bg-orange-500 hover:text-white transition">
                        En préparation
                    </button>
                    <button data-filter="delivered" class="filter-btn px-4 py-2 bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded-full hover:bg-orange-500 hover:text-white transition">
                        Livrées
                    </button>
                    <button data-filter="new" class="filter-btn px-4 py-2 bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded-full hover:bg-orange-500 hover:text-white transition">
                        Nouvelles
                    </button>
                </div>
            </div>
            
            <!-- Filtres de droite -->
            <div class="space-y-3">
                <!-- Recherche -->
                <div class="relative">
                    <input type="text" id="search-orders" placeholder="Rechercher par ID, client, adresse..." 
                        class="w-full lg:w-80 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
                
                <!-- Filtres par date -->
                <div class="flex space-x-2">
                    <div class="relative">
                        <input type="date" id="date-from" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                    </div>
                    <span class="flex items-center text-gray-500">à</span>
                    <div class="relative">
                        <input type="date" id="date-to" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                    </div>
                    <button id="apply-date-filter" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                        <i class="fas fa-filter mr-1"></i> Filtrer
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Actions en lot et exportation -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
        <div class="bulk-actions mb-4 sm:mb-0 flex flex-wrap gap-2">
            <select id="bulk-action" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                <option value="">Actions groupées</option>
                <option value="mark-processing">Marquer comme "En préparation"</option>
                <option value="mark-delivered">Marquer comme "Livrées"</option>
                <option value="mark-paid">Marquer comme "Payées"</option>
            </select>
            <button id="apply-bulk-action" class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition">
                Appliquer
            </button>
        </div>
        
        <div class="export-actions flex flex-wrap gap-2">
            <button id="export-csv" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                <i class="fas fa-file-csv mr-1"></i> Exporter CSV
            </button>
            <button id="export-pdf" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                <i class="fas fa-file-pdf mr-1"></i> Exporter PDF
            </button>
            <button id="print-orders" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition">
                <i class="fas fa-print mr-1"></i> Imprimer
            </button>
        </div>
    </div>
    
    @if(count($orders) > 0)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" id="orders-table">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-4 py-3">
                                <div class="flex items-center">
                                    <input id="select-all-orders" type="checkbox" class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                                </div>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider cursor-pointer" data-sort="id">
                                ID <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider cursor-pointer" data-sort="date">
                                Date <i class="fas fa-sort ml-1"></i>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Client
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Adresse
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
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700" id="orders-table-body">
                        @foreach($orders as $order)
                            @php
                                $clientDetails = json_decode($order->client_details ?? '{}', true);
                                $statusClass = '';
                                if (!$order->notified) {
                                    $statusClass = 'new-order bg-yellow-50 dark:bg-yellow-900/30';
                                }
                                else if ($order->status == 'delivered') {
                                    $statusClass = 'delivered-order';
                                }
                                else if ($order->status == 'processing') {
                                    $statusClass = 'processing-order';
                                }
                            @endphp
                            <tr class="order-row hover:bg-gray-50 dark:hover:bg-gray-700 transition {{ $statusClass }} {{ $order->payment_status }}" 
                                data-id="{{ $order->id }}" 
                                data-session="{{ $order->session_id }}"
                                data-date="{{ $order->created_at->format('Y-m-d') }}"
                                data-status="{{ $order->status }}"
                                data-payment="{{ $order->payment_status }}"
                                data-amount="{{ $order->amount_total }}"
                                data-client="{{ ($clientDetails['first_name'] ?? '') . ' ' . ($clientDetails['last_name'] ?? '') }}"
                                data-address="{{ $clientDetails['address'] ?? '' }}"
                                data-phone="{{ $clientDetails['phone_number'] ?? '' }}">
                                <td class="px-4 py-4">
                                    <div class="flex items-center">
                                        <input type="checkbox" class="order-checkbox w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500" value="{{ $order->id }}">
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        #{{ substr($order->session_id, 0, 8) }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        ID: {{ $order->id }}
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
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 dark:text-white line-clamp-2">
                                        {{ $clientDetails['address'] ?? '' }}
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
                                            if (is_array($cartDetails)) {
                                                foreach ($cartDetails as $item) {
                                                    if (isset($item['quantity'])) {
                                                        $itemCount += $item['quantity'];
                                                    }
                                                }
                                            }
                                        @endphp
                                        {{ $itemCount }} articles
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col space-y-1">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ $order->payment_status == 'paid' ? 'Payée' : 'En attente' }}
                                        </span>
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $order->status == 'delivered' ? 'bg-blue-100 text-blue-800' : 
                                               ($order->status == 'processing' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800') }}">
                                            {{ $order->status == 'delivered' ? 'Livrée' : 
                                               ($order->status == 'processing' ? 'En préparation' : 'À traiter') }}
                                        </span>
                                        @if (!$order->notified)
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Nouvelle
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('orders.show', $order->id) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 transition tooltip" data-tooltip="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="update-status-btn text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 transition tooltip" data-id="{{ $order->id }}" data-tooltip="Modifier le statut">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="quick-action-btn text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 transition tooltip" data-action="mark-delivered" data-id="{{ $order->id }}" data-tooltip="Marquer comme livrée">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination (si nécessaire) -->
            @if(isset($orders) && method_exists($orders, 'links'))
                <div class="px-6 py-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                    {{ $orders->links() }}
                </div>
            @endif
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
    
    <!-- Modal pour les détails rapides de commande -->
    <div id="quick-view-modal" class="fixed inset-0 flex items-center justify-center z-50 hidden">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl z-10 p-6 max-w-3xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Détails de la commande <span id="quick-view-id"></span></h3>
                <button class="close-modal text-gray-500 hover:text-gray-700 dark:text-gray-300 dark:hover:text-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div id="quick-view-content">
                <!-- Le contenu sera chargé dynamiquement -->
                <div class="animate-pulse">
                    <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-3/4 mb-2.5"></div>
                    <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/2 mb-2.5"></div>
                    <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded mb-2.5"></div>
                    <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-5/6 mb-2.5"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal pour mettre à jour le statut -->
    <div id="update-status-modal" class="fixed inset-0 flex items-center justify-center z-50 hidden">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl z-10 p-6 max-w-md w-full">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Mettre à jour le statut</h3>
                <button class="close-modal text-gray-500 hover:text-gray-700 dark:text-gray-300 dark:hover:text-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="update-status-form" method="POST">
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

                <div class="mb-4">
                    <label for="admin_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes administrateur</label>
                    <textarea id="admin_notes" name="admin_notes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white" placeholder="Notes internes pour l'équipe (non visibles par le client)"></textarea>
                </div>
                
                <div class="flex justify-end space-x-2">
                    <button type="button" class="cancel-update px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600 transition">
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Modèle de téléchargement (hidden) -->
    <div id="export-template" class="hidden">
        <table id="export-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>Montant</th>
                    <th>Statut Paiement</th>
                    <th>Statut Livraison</th>
                </tr>
            </thead>
            <tbody>
                <!-- Sera rempli dynamiquement par JS -->
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<!-- Script pour exportation CSV -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<!-- Script pour exportation PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialisation des composants et fonctionnalités
    initFilters();
    initSorting();
    initBulkActions();
    initExportButtons();
    initModals();
    initQuickActions();
    initDateFilters();
    initCheckboxes();
    setupNotifications();

    // Filtrage des commandes
    function initFilters() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const orderRows = document.querySelectorAll('.order-row');
        const searchInput = document.getElementById('search-orders');
        
        // Filtres par bouton (statut)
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
                    } else if (filter === 'new' && !row.classList.contains('new-order')) {
                        row.classList.add('hidden');
                    } else if (filter === 'paid' && row.getAttribute('data-payment') !== 'paid') {
                        row.classList.add('hidden');
                    } else if (filter === 'pending' && row.getAttribute('data-payment') !== 'pending') {
                        row.classList.add('hidden');
                    } else if (filter === 'processing' && row.getAttribute('data-status') !== 'processing') {
                        row.classList.add('hidden');
                    } else if (filter === 'delivered' && row.getAttribute('data-status') !== 'delivered') {
                        row.classList.add('hidden');
                    } else {
                        row.classList.remove('hidden');
                    }
                });
                
                // Mettre à jour les statistiques après filtrage
                updateStats();
            });
        });
        
        // Recherche
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                
                orderRows.forEach(row => {
                    const orderId = row.getAttribute('data-session').toLowerCase();
                    const client = row.getAttribute('data-client').toLowerCase();
                    const address = row.getAttribute('data-address').toLowerCase();
                    const phone = row.getAttribute('data-phone').toLowerCase();
                    
                    if (orderId.includes(searchTerm) || 
                        client.includes(searchTerm) || 
                        address.includes(searchTerm) || 
                        phone.includes(searchTerm)) {
                        row.classList.remove('hidden');
                    } else {
                        row.classList.add('hidden');
                    }
                });
                
                // Mettre à jour les statistiques après recherche
                updateStats();
            });
        }
    }
    
    // Filtrage par date
    function initDateFilters() {
        const dateFrom = document.getElementById('date-from');
        const dateTo = document.getElementById('date-to');
        const applyDateFilter = document.getElementById('apply-date-filter');
        const orderRows = document.querySelectorAll('.order-row');
        
        if (dateFrom && dateTo && applyDateFilter) {
            applyDateFilter.addEventListener('click', function() {
                const fromDate = dateFrom.value ? new Date(dateFrom.value) : null;
                const toDate = dateTo.value ? new Date(dateTo.value) : null;
                
                if (!fromDate && !toDate) {
                    orderRows.forEach(row => row.classList.remove('hidden'));
                    return;
                }
                
                orderRows.forEach(row => {
                    const orderDate = new Date(row.getAttribute('data-date'));
                    
                    if (fromDate && toDate) {
                        // Si les deux dates sont définies
                        if (orderDate >= fromDate && orderDate <= toDate) {
                            row.classList.remove('hidden');
                        } else {
                            row.classList.add('hidden');
                        }
                    } else if (fromDate) {
                        // Seulement date de début
                        if (orderDate >= fromDate) {
                            row.classList.remove('hidden');
                        } else {
                            row.classList.add('hidden');
                        }
                    } else if (toDate) {
                        // Seulement date de fin
                        if (orderDate <= toDate) {
                            row.classList.remove('hidden');
                        } else {
                            row.classList.add('hidden');
                        }
                    }
                });
                
                // Mettre à jour les statistiques après filtrage par date
                updateStats();
            });
        }
    }
    
    // Tri des colonnes
    function initSorting() {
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
                        valueA = a.getAttribute('data-id');
                        valueB = b.getAttribute('data-id');
                    } else if (column === 'date') {
                        valueA = new Date(a.getAttribute('data-date'));
                        valueB = new Date(b.getAttribute('data-date'));
                    } else if (column === 'amount') {
                        valueA = parseFloat(a.getAttribute('data-amount'));
                        valueB = parseFloat(b.getAttribute('data-amount'));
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
    }
    
    // Actions en lot
    function initBulkActions() {
        const bulkActionSelect = document.getElementById('bulk-action');
        const applyBulkActionButton = document.getElementById('apply-bulk-action');
        
        if (bulkActionSelect && applyBulkActionButton) {
            applyBulkActionButton.addEventListener('click', async function() {
                const action = bulkActionSelect.value;
                
                if (!action) {
                    alert('Veuillez sélectionner une action.');
                    return;
                }
                
                const selectedOrders = Array.from(document.querySelectorAll('.order-checkbox:checked'))
                    .map(checkbox => checkbox.value);
                
                if (selectedOrders.length === 0) {
                    alert('Veuillez sélectionner au moins une commande.');
                    return;
                }
                
                if (confirm(`Êtes-vous sûr de vouloir appliquer l'action "${action}" à ${selectedOrders.length} commande(s) ?`)) {
                    try {
                        // Déterminer le nouveau statut en fonction de l'action
                        let newStatus = '';
                        let newPaymentStatus = '';
                        
                        if (action === 'mark-processing') {
                            newStatus = 'processing';
                        } else if (action === 'mark-delivered') {
                            newStatus = 'delivered';
                        } else if (action === 'mark-paid') {
                            newPaymentStatus = 'paid';
                        }
                        
                        // Pour chaque commande sélectionnée, appliquer l'action
                        for (const orderId of selectedOrders) {
                            const formData = new FormData();
                            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                            
                            if (newStatus) {
                                formData.append('status', newStatus);
                            }
                            
                            if (newPaymentStatus) {
                                formData.append('payment_status', newPaymentStatus);
                            }
                            
                            // Si aucun des deux n'est défini, passer à la commande suivante
                            if (!newStatus && !newPaymentStatus) continue;
                            
                            // Envoyer la requête
                            await fetch(`/admin_dashboard/orders/update-status/${orderId}`, {
                                method: 'POST',
                                body: formData
                            });
                        }
                        
                        // Recharger la page après le traitement
                        location.reload();
                    } catch (error) {
                        console.error('Erreur lors de l\'application de l\'action en lot:', error);
                        alert('Une erreur est survenue lors de l\'application de l\'action en lot.');
                    }
                }
            });
        }
    }
    
    // Exportation
    function initExportButtons() {
        const exportCsvButton = document.getElementById('export-csv');
        const exportPdfButton = document.getElementById('export-pdf');
        const printButton = document.getElementById('print-orders');
        
        // Exportation CSV
        if (exportCsvButton) {
            exportCsvButton.addEventListener('click', function() {
                // Préparer les données
                const visibleRows = Array.from(document.querySelectorAll('.order-row:not(.hidden)'));
                
                if (visibleRows.length === 0) {
                    alert('Aucune commande à exporter.');
                    return;
                }
                
                // Créer le contenu CSV
                let csvContent = 'ID,Date,Client,Téléphone,Adresse,Montant,Statut Paiement,Statut Livraison\n';
                
                visibleRows.forEach(row => {
                    const id = row.getAttribute('data-session');
                    const date = row.getAttribute('data-date');
                    const client = row.getAttribute('data-client');
                    const phone = row.getAttribute('data-phone');
                    const address = row.getAttribute('data-address').replace(/,/g, ' ');
                    const amount = row.getAttribute('data-amount');
                    const paymentStatus = row.getAttribute('data-payment') === 'paid' ? 'Payée' : 'En attente';
                    const status = row.getAttribute('data-status') === 'delivered' ? 'Livrée' : 
                                  (row.getAttribute('data-status') === 'processing' ? 'En préparation' : 'À traiter');
                    
                    csvContent += `"${id}","${date}","${client}","${phone}","${address}","${amount}€","${paymentStatus}","${status}"\n`;
                });
                
                // Télécharger le fichier CSV
                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8' });
                saveAs(blob, `commandes_${new Date().toISOString().split('T')[0]}.csv`);
            });
        }
        
        // Exportation PDF
        if (exportPdfButton && window.jspdf && window.jspdf.jsPDF) {
            exportPdfButton.addEventListener('click', function() {
                // Préparer les données
                const visibleRows = Array.from(document.querySelectorAll('.order-row:not(.hidden)'));
                
                if (visibleRows.length === 0) {
                    alert('Aucune commande à exporter.');
                    return;
                }
                
                // Créer le PDF
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();
                
                // Titre
                doc.setFontSize(18);
                doc.text('Rapport des Commandes StreetFood Gourmet', 14, 22);
                
                doc.setFontSize(11);
                doc.text(`Date d'exportation: ${new Date().toLocaleDateString()}`, 14, 30);
                
                // Préparer les données pour le tableau
                const tableData = visibleRows.map(row => [
                    row.getAttribute('data-session').substring(0, 8),
                    new Date(row.getAttribute('data-date')).toLocaleDateString(),
                    row.getAttribute('data-client'),
                    row.getAttribute('data-amount') + '€',
                    row.getAttribute('data-payment') === 'paid' ? 'Payée' : 'En attente',
                    row.getAttribute('data-status') === 'delivered' ? 'Livrée' : 
                    (row.getAttribute('data-status') === 'processing' ? 'En préparation' : 'À traiter')
                ]);
                
                // Créer le tableau
                doc.autoTable({
                    head: [['ID', 'Date', 'Client', 'Montant', 'Paiement', 'Statut']],
                    body: tableData,
                    startY: 40,
                    theme: 'grid',
                    styles: {
                        fontSize: 9,
                        cellPadding: 3
                    },
                    headStyles: {
                        fillColor: [235, 102, 45],
                        textColor: [255, 255, 255],
                        fontStyle: 'bold'
                    },
                    alternateRowStyles: {
                        fillColor: [245, 245, 245]
                    }
                });
                
                // Télécharger le PDF
                doc.save(`commandes_${new Date().toISOString().split('T')[0]}.pdf`);
            });
        }
        
        // Impression
        if (printButton) {
            printButton.addEventListener('click', function() {
                window.print();
            });
        }
    }
    
    // Gestion des modales
    function initModals() {
        const modals = document.querySelectorAll('#update-status-modal, #quick-view-modal');
        const closeButtons = document.querySelectorAll('.close-modal, .cancel-update');
        const updateButtons = document.querySelectorAll('.update-status-btn');
        const updateForm = document.getElementById('update-status-form');
        
        // Ouvrir les modales
        updateButtons.forEach(button => {
            button.addEventListener('click', function() {
                const orderId = this.getAttribute('data-id');
                const orderRow = document.querySelector(`.order-row[data-id="${orderId}"]`);
                const modal = document.getElementById('update-status-modal');
                
                // Mettre à jour l'ID de la commande dans le formulaire
                document.getElementById('order-id').value = orderId;
                
                // Pré-remplir les sélecteurs avec les valeurs actuelles
                document.getElementById('status').value = orderRow.getAttribute('data-status');
                document.getElementById('payment_status').value = orderRow.getAttribute('data-payment');
                
                // Mettre à jour l'action du formulaire
                updateForm.action = `/admin_dashboard/orders/update-status/${orderId}`;
                
                // Afficher la modale
                modal.classList.remove('hidden');
            });
        });
        
        // Fermer les modales
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                modals.forEach(modal => modal.classList.add('hidden'));
            });
        });
        
        // Fermer les modales en cliquant à l'extérieur
        modals.forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        });
        
        // Fermer les modales avec Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                modals.forEach(modal => modal.classList.add('hidden'));
            }
        });
    }
    
    // Actions rapides
    function initQuickActions() {
        const quickActionButtons = document.querySelectorAll('.quick-action-btn');
        
        quickActionButtons.forEach(button => {
            button.addEventListener('click', async function() {
                const action = this.getAttribute('data-action');
                const orderId = this.getAttribute('data-id');
                
                try {
                    // Déterminer l'action à effectuer
                    let newStatus = '';
                    let newPaymentStatus = '';
                    
                    if (action === 'mark-processing') {
                        newStatus = 'processing';
                    } else if (action === 'mark-delivered') {
                        newStatus = 'delivered';
                    } else if (action === 'mark-paid') {
                        newPaymentStatus = 'paid';
                    }
                    
                    // Préparer les données
                    const formData = new FormData();
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                    
                    if (newStatus) {
                        formData.append('status', newStatus);
                    }
                    
                    if (newPaymentStatus) {
                        formData.append('payment_status', newPaymentStatus);
                    }
                    
                    // Envoyer la requête
                    const response = await fetch(`/admin_dashboard/orders/update-status/${orderId}`, {
                        method: 'POST',
                        body: formData
                    });
                    
                    if (response.ok) {
                        // Mettre à jour visuellement la ligne sans recharger la page
                        const orderRow = document.querySelector(`.order-row[data-id="${orderId}"]`);
                        
                        if (newStatus) {
                            orderRow.setAttribute('data-status', newStatus);
                            const statusBadge = orderRow.querySelector('td:nth-child(7) .inline-flex:nth-child(2)');
                            
                            if (newStatus === 'delivered') {
                                statusBadge.className = 'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800';
                                statusBadge.textContent = 'Livrée';
                                
                                // Ajouter la classe pour le style visuel
                                orderRow.classList.add('delivered-order');
                                orderRow.classList.remove('processing-order');
                            } else if (newStatus === 'processing') {
                                statusBadge.className = 'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800';
                                statusBadge.textContent = 'En préparation';
                                
                                // Ajouter la classe pour le style visuel
                                orderRow.classList.add('processing-order');
                                orderRow.classList.remove('delivered-order');
                            } else {
                                statusBadge.className = 'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800';
                                statusBadge.textContent = 'À traiter';
                                
                                // Retirer les classes de style
                                orderRow.classList.remove('processing-order', 'delivered-order');
                            }
                        }
                        
                        if (newPaymentStatus) {
                            orderRow.setAttribute('data-payment', newPaymentStatus);
                            const paymentBadge = orderRow.querySelector('td:nth-child(7) .inline-flex:first-child');
                            
                            if (newPaymentStatus === 'paid') {
                                paymentBadge.className = 'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800';
                                paymentBadge.textContent = 'Payée';
                                
                                // Mettre à jour la classe
                                orderRow.classList.add('paid');
                                orderRow.classList.remove('pending');
                            } else {
                                paymentBadge.className = 'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800';
                                paymentBadge.textContent = 'En attente';
                                
                                // Mettre à jour la classe
                                orderRow.classList.add('pending');
                                orderRow.classList.remove('paid');
                            }
                        }
                        
                        // Afficher un message de confirmation
                        showNotification('success', 'Statut mis à jour avec succès');
                    } else {
                        showNotification('error', 'Erreur lors de la mise à jour du statut');
                    }
                } catch (error) {
                    console.error('Erreur lors de l\'action rapide:', error);
                    showNotification('error', 'Une erreur est survenue');
                }
            });
        });
    }
    
    // Gestion des cases à cocher
    function initCheckboxes() {
        const selectAllCheckbox = document.getElementById('select-all-orders');
        const orderCheckboxes = document.querySelectorAll('.order-checkbox');
        
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                orderCheckboxes.forEach(checkbox => {
                    // Ne sélectionner que les commandes visibles
                    if (!checkbox.closest('tr').classList.contains('hidden')) {
                        checkbox.checked = selectAllCheckbox.checked;
                    }
                });
            });
        }
    }
    
    // Système de notifications
    function setupNotifications() {
        const notificationContainer = document.getElementById('notification-container');
        
        // Vérifier les nouvelles commandes
        function checkNewOrders() {
            fetch('/admin_dashboard/orders/refresh')
                .then(response => response.json())
                .then(data => {
                    if (data.newOrders) {
                        notificationContainer.innerHTML = `
                            <div class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold">
                                ${data.count}
                            </div>
                            <button id="refresh-orders" class="px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600 transition flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i> Nouvelles commandes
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
        
        // Marquer les commandes comme vues
        if (document.querySelectorAll('.new-order').length > 0) {
            fetch('/admin_dashboard/orders/mark-viewed', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
        }
    }
    
    // Afficher une notification temporaire
    function showNotification(type, message) {
        // Créer une notification
        const notification = document.createElement('div');
        notification.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg shadow-lg ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        } text-white z-50 flex items-center`;
        
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
            ${message}
        `;
        
        // Ajouter au document
        document.body.appendChild(notification);
        
        // Supprimer après 3 secondes
        setTimeout(() => {
            notification.classList.add('opacity-0', 'transition-opacity', 'duration-500');
            setTimeout(() => {
                notification.remove();
            }, 500);
        }, 3000);
    }
    
    // Mettre à jour les statistiques en fonction des lignes visibles
    function updateStats() {
        const visibleRows = document.querySelectorAll('.order-row:not(.hidden)');
        const totalOrdersEl = document.getElementById('total-orders');
        const paidOrdersEl = document.getElementById('paid-orders');
        const pendingOrdersEl = document.getElementById('pending-orders');
        const totalRevenueEl = document.getElementById('total-revenue');
        
        if (totalOrdersEl) {
            totalOrdersEl.textContent = visibleRows.length;
        }
        
        if (paidOrdersEl) {
            const paidCount = Array.from(visibleRows).filter(row => row.getAttribute('data-payment') === 'paid').length;
            paidOrdersEl.textContent = paidCount;
        }
        
        if (pendingOrdersEl) {
            const pendingCount = Array.from(visibleRows).filter(row => row.getAttribute('data-payment') === 'pending').length;
            pendingOrdersEl.textContent = pendingCount;
        }
        
        if (totalRevenueEl) {
            let totalRevenue = 0;
            visibleRows.forEach(row => {
                if (row.getAttribute('data-payment') === 'paid') {
                    totalRevenue += parseFloat(row.getAttribute('data-amount') || 0);
                }
            });
            totalRevenueEl.textContent = totalRevenue.toFixed(2) + ' €';
        }
    }
});
</script>
@endpush
@endsection