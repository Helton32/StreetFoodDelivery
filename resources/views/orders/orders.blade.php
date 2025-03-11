<x-app-layout>

@vite('resources/css/app.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<div class="container mx-auto py-8">
    <h2 class="text-4xl font-bold text-center text-gray-900 dark:text-white mb-8">Liste des Commandes</h2>

    <!-- Bouton de rafraîchissement -->
    <div class="text-center mb-8">
        <button id="refreshOrders" class="inline-block bg-gradient-to-r from-blue-500 to-teal-500 text-white text-lg font-semibold py-3 px-6 rounded-lg shadow-lg hover:opacity-90 transition duration-300">
            <i class="fas fa-sync-alt mr-2"></i> Vérifier les nouvelles commandes
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($orders as $order)
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="text-xl font-semibold text-gray-900 dark:text-white">Commande #{{ $order->id }}</h5>
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
                
                <div class="mb-4">
                    <p class="text-lg font-semibold text-gray-900 dark:text-white">Email: <span class="text-gray-700 dark:text-gray-300">{{ $order->customer_email }}</span></p>
                    <p class="text-lg font-semibold text-gray-900 dark:text-white">Nom: <span class="text-gray-700 dark:text-gray-300">{{ $order->first_name }} {{ $order->last_name }}</span></p>
                    <p class="text-lg font-semibold text-gray-900 dark:text-white">Adresse: <span class="text-gray-700 dark:text-gray-300">{{ $order->address }}</span></p>
                    <p class="text-lg font-semibold text-gray-900 dark:text-white">Téléphone: <span class="text-gray-700 dark:text-gray-300">{{ $order->phone_number }}</span></p>
                    <p class="text-lg font-semibold text-gray-900 dark:text-white">Montant: <span class="text-gray-700 dark:text-gray-300">{{ number_format($order->amount_total, 2) }} €</span></p>
                    <p class="text-lg font-semibold text-gray-900 dark:text-white">Statut: 
                        <span class="font-bold 
                            @if($order->payment_status == 'completed')
                                text-green-500
                            @elseif($order->payment_status == 'pending')
                                text-yellow-500
                            @else
                                text-red-500
                            @endif">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </p>
                </div>

                <div class="mb-4">
                    <h6 class="text-lg font-semibold text-gray-900 dark:text-white">🛍️ Détails du Panier:</h6>
                    <ul class="list-none space-y-2 text-gray-800 dark:text-gray-300">
                        @foreach(json_decode($order->cart_details, true) as $item)
                            <li class="bg-gray-50 dark:bg-gray-700 p-3 rounded-lg shadow">
                                <span class="font-semibold">{{ $item['name'] }}</span> - 
                                <span class="text-gray-600 dark:text-gray-400">{{ $item['quantity'] }} x {{ number_format($item['price'], 2) }} €</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="text-center">
                    <a href="{{ route('orders.show', $order->id) }}" class="inline-block bg-gradient-to-r from-green-500 to-teal-500 text-white text-lg font-semibold py-3 px-6 rounded-lg shadow-lg hover:opacity-90 transition duration-300">
                        <i class="fas fa-eye mr-2"></i>Voir la commande
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    // JavaScript pour vérifier les nouvelles commandes
    document.getElementById('refreshOrders').addEventListener('click', function() {
        fetch('/orders/refresh')  // Cette route renvoie les nouvelles commandes
            .then(response => response.json())
            .then(data => {
                if (data.newOrders) {
                    alert('Il y a de nouvelles commandes!');
                    // Rafraîchir la page ou mettre à jour la liste des commandes
                    location.reload();  // Rafraîchit la page pour charger les nouvelles commandes
                } else {
                    alert('Aucune nouvelle commande');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue');
            });
    });
</script>
</x-app-layout>
