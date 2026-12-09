<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InscriptionCourController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/');
});

// Pages accessibles uniquement si l'utilisateur N'EST PAS connecté
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [LoginController::class, 'showInscription']);
    Route::post('/inscription', [LoginController::class, 'inscription']);

    // Inscription-cour
    Route::get('/inscription-cour', [InscriptionCourController::class, 'page_inscription']);

    // Matiere
    Route::get('/matiere/create', [MatiereController::class, 'create_mat']);
    Route::get('/matiere', [MatiereController::class, 'index_mat']);

    Route::get('/connexion', [LoginController::class, 'showConnexion'])->name('login');
    Route::post('/connexion', [LoginController::class, 'connexion']);
    Route::get('/', function () {
        return view('welcome');
    });

});

// Pages accessibles uniquement si l'utilisateur EST connecté
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
    Route::post('/deconnexion', [LoginController::class, 'deconnexion']);

    // Une route resource relie les sept actions du CRUD au contrôleur.
    Route::resourceVerbs(['create' => 'creer', 'edit' => 'modifier']);
    Route::resource('produits', ProductController::class)->parameters(['produits' => 'product']);
    Route::resource('categories', CategoryController::class);

    // Gestion des étudiants
    Route::get('/etudiant', function () {
        return view('etudiant.indesx');
    });

    Route::get('/etudiant/create', function () {
        return view('etudiant.create');
    });

    Route::get('/etudiant/{id}/edite', function ($id) {
        return view('etudiant.edite');
    });

    // Gestion des formations
    Route::get('/formation', function () {
        return view('formation.index_for');
    });

    Route::get('/formation/create_for', function () {
        return view('formation.create_for');
    });

    Route::get('/formation/{id}/edite_for', function ($id) {
        return view('formation.edite_for');
    });

});
