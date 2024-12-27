
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Page de paiement</h1>
    <form action="{{ route('payment.checkout') }}" method="POST">
        @csrf
        <button id="checkout-button" class="btn btn-success">Payer maintenant</button>
    </form>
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
