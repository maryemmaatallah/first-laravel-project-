{{--<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $titre }}</title>

    <style>
        body {
            font-family: Arial;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }

        h1 {
            color: #FF2D20;
        }
    </style>
</head>
<body>

    <h1>{{ $titre }}</h1>
    <p>{{ $description }}</p>

</body>
</html>--}}

@extends('layouts.app')
@section('title', 'Accueil')
@section('content')
    <h1>{{ $titre }}</h1>
    <p>{{ $description }}</p>

@endsection
