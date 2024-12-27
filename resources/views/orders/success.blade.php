@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Merci pour votre commande !</h1>
    <p>Votre commande a été prise en charge.</p>
    <a href="{{ route('home') }}" class="btn btn-primary">Retour au menu</a>
</div>
@endsection
