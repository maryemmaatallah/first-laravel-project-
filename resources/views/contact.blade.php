
@extends('layouts.app')
@section('title', 'Accueil')
@section('content')
    <h1>Contactez-nous</h1>
    <div class="info">
        <strong>Email :</strong> {{ $contacts['email'] }}
    </div>
    <div class="info">
        <strong>Téléphone :</strong> {{ $contacts['telephone'] }}
    </div>
    <div class="info">
        <strong>Adresse :</strong> {{ $contacts['adresse'] }}
    </div>
@endsection
