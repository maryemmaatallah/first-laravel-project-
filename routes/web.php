<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TaskController;
/*Route::get('/', function () {
    return view('welcome');
});
// Route 2 : Page À propos
/*Route::get('/about', function () {
    return '<h1>À propos de nous</h1>
            <p>Nous sommes une équipe Laravel !</p>';
});
Route::get('/about', [PageController::class, 'about']);
// Route 3 : Contact
/*Route::get('/contact', function () {
    return '<h1>Contactez-nous</h1>
            <p>Email : contact@laravel.com</p>';
});
Route::get('/contact', [PageController::class, 'contact']);



// Route 4 : Services
/*Route::get('/services', function () {
    return '<h1>Nos Services</h1>
            <ul>
                <li>Développement Web</li>
                <li>Applications Mobile</li>
            </ul>';
});*/
/*Route::get('/services', [PageController::class, 'services']);

// Route avec paramètre obligatoire
Route::get('/utilisateur/{nom}', function ($nom) {
    return "<h1>Profil de $nom</h1>
            <p>Bienvenue sur votre page !</p>";
});
// Route avec paramètre optionnel
Route::get('/bonjour/{nom?}', function ($nom = 'Visiteur') {
return "<h1>Bonjour, $nom !</h1>";
});
// Route avec contrainte (seulement des chiffres)
Route::get('/produit/{id}', function ($id) {
return "<h1>Produit #$id</h1>";
})->where('id', '[0-9]+');

Route::get('/calculer/{a}/{b}', function ($a, $b) {
    $somme = $a + $b;
    return "<h1>La somme de $a et $b est : $somme</h1>";
});
Route::get("/age/{age}", function ($age) {
    if ($age >= 18) {
        return "Vous êtes majeur.";
    } else {
        return "Vous êtes mineur.";
    }
});
Route::get('/equipe/{membre?}', function ($membre = null) {

    $equipe = [
        "ala",
        "sara",
        "ranim",
        "yasmine"
    ];

    if ($membre === null) {
        return "Toute l'équipe";
    }

    if (in_array($membre, $equipe)) {
        return "Membre de l'équipe : " . $membre;
    }

    return "Ce membre n'existe pas";
});
Route::get('/', [PageController::class, 'home']);

Route::get('/profil', function () {
    return view('profil', [
        'nom'   => 'Alice',
        'age'   => 25,
        'ville' => 'Paris'
    ]);
});
Route::get('/produits', function () {

    $produits = [
        ['nom' => 'Ordinateur', 'prix' => 899],
        ['nom' => 'Souris', 'prix' => 25],
        ['nom' => 'Clavier', 'prix' => 65],
        ['nom' => 'Écran', 'prix' => 299],
    ];

    return view('produits', ['produits' => $produits]);
});*/

//tp3
// Redirige / vers la liste des tâches
Route::get('/', fn() => redirect()->route('tasks.index'));

// Route page services (hors bloc commenté historique)
Route::get('/services', [PageController::class, 'services'])->name('services');

// Génère automatiquement les 7 routes CRUD
Route::resource('tasks', TaskController::class);
