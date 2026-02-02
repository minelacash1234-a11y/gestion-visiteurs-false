<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{LoginController, RegisterController};
use App\Http\Controllers\TableauDeBord\TableauDeBordController;
use App\Http\Controllers\Gestion\{
    VisiteurController,
    VisiteController,
    SecurityController,
    RendezVousController,
    AlerteController,
    BadgeController,
    SalleController
};
use App\Http\Controllers\Rapports\RapportVisiteController;
use App\Http\Controllers\Administration\{
    UserController,
    ParametreController,
    JournalController
};

/*
|--------------------------------------------------------------------------
| 1. ACCÈS PUBLIC & AUTHENTIFICATION
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check() ? redirect()->route('tableau_de_bord.index') : redirect()->route('login');
});

// --- ROUTES DE VALIDATION PAR EMAIL (PUBLIQUES) ---
// Cette route doit être hors du middleware 'auth' pour que l'hôte puisse cliquer depuis son mail sans être forcé de se connecter
Route::get('/rendez-vous/statut/{id}/{statut}', [RendezVousController::class, 'updateStatut'])
    ->name('rendez_vous.updateStatut');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| 2. ESPACE SÉCURISÉ (Authentifié)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /** --- TABLEAU DE BORD --- **/
    Route::get('/tableau-de-bord', [TableauDeBordController::class, 'index'])->name('tableau_de_bord.index');
    Route::get('/api/stats-dashboard', [TableauDeBordController::class, 'getStatsAjax'])->name('api.stats');

    /** --- GESTION DES VISITEURS --- **/
    Route::prefix('visiteurs')->name('visiteurs.')->group(function () {
        Route::get('/securite/journaux', [SecurityController::class, 'indexLogs'])->name('securite.logs');
        Route::post('/store-ajax', [VisiteurController::class, 'storeAjax'])->name('store.ajax');
        Route::patch('/{id}/securite/toggle', [SecurityController::class, 'toggleVisiteur'])->name('securite.toggle');
    });
    Route::resource('visiteurs', VisiteurController::class);

    /** --- GESTION DES VISITES --- **/
    Route::prefix('visites')->name('visites.')->group(function () {
        Route::get('/search-ajax', [VisiteController::class, 'searchVisiteur'])->name('search'); 
        Route::get('/export-pdf', [VisiteController::class, 'export'])->name('export');
        Route::get('/scan/{code}', [VisiteController::class, 'traiterScan'])->name('scan');

        Route::patch('/{visite}/terminer', [VisiteController::class, 'terminer'])->name('terminer');
        Route::patch('/{visite}/annuler', [VisiteController::class, 'annuler'])->name('annuler');
    });
    Route::resource('visites', VisiteController::class)->only(['index', 'create', 'store', 'show']);

    /** --- GESTION DES RENDEZ-VOUS --- **/
    Route::prefix('rendez-vous')->name('rendez_vous.')->group(function () {
        Route::get('/{id}/print', [RendezVousController::class, 'printBadge'])->name('print');
        Route::post('/{id}/check-in', [RendezVousController::class, 'checkIn'])->name('checkin');
        Route::post('/{id}/check-out', [RendezVousController::class, 'checkOut'])->name('checkout');
    });
    // Correction du paramètre pour éviter les erreurs de injection de modèle (RendezVous $rendez_vous)
    Route::resource('rendez-vous', RendezVousController::class)
        ->names('rendez_vous')
        ->parameters(['rendez-vous' => 'rendez_vous']);

    /** --- LOGISTIQUE (BADGES & SALLES) --- **/
    Route::patch('badges/{badge}/statut', [BadgeController::class, 'updateStatut'])->name('badges.updateStatut');
    Route::resource('badges', BadgeController::class);

    Route::patch('salles/{salle}/statut', [SalleController::class, 'updateStatut'])->name('salles.updateStatut');
    Route::resource('salles', SalleController::class);

    /** --- ALERTES & RAPPORTS --- **/
    Route::resource('alertes', AlerteController::class)->only(['index']);
    Route::prefix('alertes')->name('alertes.')->group(function () {
        Route::post('/{id}/escalader', [AlerteController::class, 'escalader'])->name('escalader');
        Route::patch('/{id}/forcer-sortie', [AlerteController::class, 'forcerSortie'])->name('forcer-sortie');
    });

    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/visites/journalier', [RapportVisiteController::class, 'journalier'])->name('journalier');
        Route::get('/visites/export-excel', [RapportVisiteController::class, 'exportExcel'])->name('export.excel');
    });

    /** --- ADMINISTRATION --- **/
    Route::resource('utilisateurs', UserController::class);
    Route::get('/journaux', [JournalController::class, 'index'])->name('journaux.index');
    Route::get('/parametres', [ParametreController::class, 'index'])->name('parametres.index');
    Route::patch('/parametres', [ParametreController::class, 'update'])->name('parametres.update');
});