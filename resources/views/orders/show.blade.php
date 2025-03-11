
<div class="container">
    <h2>Détails de la commande</h2>
    <ul>
        <li><strong>Session ID :</strong> {{ $order->session_id }}</li>
        <li><strong>Nom :</strong> {{ $order->first_name }} {{ $order->last_name }}</li>
        <li><strong>Adresse :</strong> {{ $order->address }}</li>
        <li><strong>Téléphone :</strong> {{ $order->phone_number }}</li>
        <li><strong>Montant :</strong> {{ $order->amount_total }} €</li>
        <li><strong>Statut :</strong> {{ $order->payment_status }}</li>
        <li><strong>Date :</strong> {{ $order->created_at }}</li>
    </ul>
</div>
