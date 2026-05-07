<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Site Laravel')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; }
        nav { background: #FF2D20; padding: 20px; }
        nav ul { list-style: none; display: flex; gap: 20px; max-width: 1200px; margin: 0 auto; }
        nav a { color: white; text-decoration: none; font-weight: bold; padding: 10px 15px; border-radius: 5px; }
        nav a:hover { background: rgba(255,255,255,0.2); }
        nav button { background: none; border: none; color: white; font-weight: bold; cursor: pointer; padding: 10px 15px; border-radius: 5px; }
        nav button:hover { background: rgba(255,255,255,0.2); }
        .container { max-width: 1200px; margin: 40px auto; padding: 20px; }
        footer { background: #333; color: white; text-align: center; padding: 30px; margin-top: 50px; }
        h1 { color: #FF2D20; margin-bottom: 20px; }
    </style>
    @yield('styles')
</head>
<body>

<nav>
    <ul>
        <li><a href="/about">À propos</a></li>
        <li><a href="/contact">Contact</a></li>
        <li><a href="/services">Services</a></li>

        @auth
        <li><a href="{{ route('tasks.index') }}">Mes Tâches</a></li>
        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li><a href="{{ route('profile.edit') }}">Profil</a></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Déconnexion ({{ auth()->user()->name }})</button>
            </form>
        </li>
        @else
        <li><a href="{{ route('login') }}">Connexion</a></li>
        <li><a href="{{ route('register') }}">S'inscrire</a></li>
        @endauth
    </ul>
</nav>

<div class="container">
    @if(session('success'))
    <div style="background:#d4edda; color:#155724; padding:15px; border-radius:5px; margin-bottom:20px;">
        {{ session('success') }}
    </div>
    @endif

    @yield('content')
</div>

<footer>
    <p>&copy; {{ date('Y') }} Mon Site Laravel. Tous droits réservés.</p>
</footer>

@yield('scripts')
</body>
</html>
