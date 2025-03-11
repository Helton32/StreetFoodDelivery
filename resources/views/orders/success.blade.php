@vite('resources/css/app.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<div class="min-h-screen bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center px-6">
    <div class="bg-white dark:bg-gray-800 shadow-2xl rounded-lg p-8 max-w-lg w-full text-center">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Merci pour votre commande, {{ $order->first_name }} ! 🎉</h2>
        
        <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg shadow-md mb-6">
            <p class="text-lg font-semibold text-gray-900 dark:text-white">🛒 Numéro de commande : <span class="font-bold">{{ $order->id }}</span></p>
            <p class="text-lg font-semibold text-gray-900 dark:text-white">💰 Montant total : <span class="font-bold">{{ number_format($order->amount_total, 2) }} €</span></p>
            <p class="text-lg font-semibold text-gray-900 dark:text-white">📍 Adresse : <span class="font-bold">{{ $order->address }}</span></p>
            <p class="text-lg font-semibold text-gray-900 dark:text-white">📞 Téléphone : <span class="font-bold">{{ $order->phone_number }}</span></p>
            <p class="text-lg font-semibold text-gray-900 dark:text-white">💳 Statut du paiement : 
                <span class="font-bold {{ $order->payment_status == 'completed' ? 'text-green-500' : 'text-red-500' }}">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </p>
        </div>

        <h4 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">🛍️ Détails de votre panier :</h4>
        <ul class="space-y-2 text-gray-800 dark:text-gray-300 text-left">
            @foreach(json_decode($order->cart_details, true) as $item)
                <li class="bg-gray-50 dark:bg-gray-700 p-3 rounded-lg shadow">
                    <span class="font-semibold">{{ $item['name'] }}</span> - 
                    <span class="text-gray-600 dark:text-gray-400">{{ $item['quantity'] }} x {{ number_format($item['price'], 2) }} €</span>
                </li>
            @endforeach
        </ul>

        <a href="{{ route('home') }}" class="mt-6 inline-block bg-gradient-to-r from-green-500 to-teal-500 text-white text-lg font-semibold py-3 px-6 rounded-lg shadow-lg hover:opacity-90 transition duration-300">
            <i class="fas fa-home mr-2"></i>Retour à l'accueil
        </a>
    </div>
</div>