@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Votre commande n'a pas abouti</h1>
    <p>Veuillez réessayer.</p>
    <a href="{{ route('home') }}" class="btn btn-primary">Retour au menu</a>
</div>
@endsection
