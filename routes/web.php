<?php

use Illuminate\Support\Facades\{Route, Mail};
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
    JournalController,
    AgentController
};
use App\Mail\WelcomeAgentMail;
use App\Models\Agent;

/*
|--------------------------------------------------------------------------
| 1. ACCÈS PUBLIC & AUTHENTIFICATION
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check() ? redirect()->route('tableau_de_bord.index') : redirect()->route('login');
});

// Validation/Refus RDV via email (Accès public)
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

    /** --- 1. TABLEAU DE BORD --- **/
    Route::get('/tableau-de-bord', [TableauDeBordController::class, 'index'])->name('tableau_de_bord.index');
    Route::get('/api/stats-dashboard', [TableauDeBordController::class, 'getStatsAjax'])->name('api.stats');

    /** --- 2. GESTION DES AGENTS (Administration) --- **/
    Route::prefix('administration')->group(function () {
        Route::get('/agents/search', [AgentController::class, 'search'])->name('agents.search');
        Route::get('/agents/{id}/imprimer-badge', [AgentController::class, 'imprimerBadge'])->name('agents.imprimerBadge');
        Route::resource('agents', AgentController::class);
    });

    /** --- 3. GESTION DES VISITEURS --- **/
    // Route de recherche Select2 (doit être avant le resource)
    Route::get('visiteurs/search', [VisiteurController::class, 'search'])->name('visiteurs.search');
    
    Route::prefix('visiteurs')->name('visiteurs.')->group(function () {
        Route::get('/securite/journaux', [SecurityController::class, 'indexLogs'])->name('securite.logs');
        Route::post('/store-ajax', [VisiteurController::class, 'storeAjax'])->name('store.ajax');
        Route::patch('/{id}/securite/toggle', [SecurityController::class, 'toggleVisiteur'])->name('securite.toggle');
    });
    Route::resource('visiteurs', VisiteurController::class);

    /** --- 4. GESTION DES VISITES --- **/
    Route::prefix('visites')->name('visites.')->group(function () {
        // Route capitale pour le JS de la vue Create
        Route::get('/agent-details/{id}', [VisiteController::class, 'getAgentDetails'])->name('agent-details');
        
        Route::get('/export-pdf', [VisiteController::class, 'export'])->name('export');
        Route::get('/scan/{code}', [VisiteController::class, 'traiterScan'])->name('scan');
        Route::patch('/{visite}/terminer', [VisiteController::class, 'terminer'])->name('terminer');
        Route::patch('/{visite}/annuler', [VisiteController::class, 'annuler'])->name('annuler');
    });
    Route::resource('visites', VisiteController::class)->only(['index', 'create', 'store', 'show']);

    /** --- 5. GESTION DES RENDEZ-VOUS --- **/
    Route::prefix('rendez-vous')->name('rendez_vous.')->group(function () {
        Route::get('/{id}/print', [RendezVousController::class, 'printBadge'])->name('print');
        Route::post('/{id}/check-in', [RendezVousController::class, 'checkIn'])->name('checkin');
        Route::post('/{id}/check-out', [RendezVousController::class, 'checkOut'])->name('checkout');
    });
    Route::resource('rendez-vous', RendezVousController::class)
        ->names('rendez_vous')
        ->parameters(['rendez-vous' => 'rendez_vous']);

    /** --- 6. LOGISTIQUE (BADGES & SALLES) --- **/
    Route::patch('badges/{badge}/statut', [BadgeController::class, 'updateStatut'])->name('badges.updateStatut');
    Route::resource('badges', BadgeController::class);

    Route::prefix('salles')->name('salles.')->group(function () {
        Route::get('/export-global-pdf', [SalleController::class, 'exportGlobalPDF'])->name('pdf-global');
        Route::get('/{id}/pdf', [SalleController::class, 'exporterPDF'])->name('pdf');
        Route::patch('/{id}/statut', [SalleController::class, 'updateStatut'])->name('updateStatut');
        Route::post('/{id}/forcer-liberation', [SalleController::class, 'forcerLiberation'])->name('forcer-liberation');
    });
    Route::resource('salles', SalleController::class);

    /** --- 7. ALERTES & RAPPORTS --- **/
    Route::prefix('alertes')->name('alertes.')->group(function () {
        Route::post('/{id}/escalader', [AlerteController::class, 'escalader'])->name('escalader');
        Route::patch('/{id}/forcer-sortie', [AlerteController::class, 'forcerSortie'])->name('forcer-sortie');
    });
    Route::resource('alertes', AlerteController::class)->only(['index']);

    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/visites/journalier', [RapportVisiteController::class, 'journalier'])->name('journalier');
        Route::get('/visites/export-excel', [RapportVisiteController::class, 'exportExcel'])->name('export.excel');
    });

    /** --- 8. ADMINISTRATION & MAINTENANCE --- **/
    Route::resource('utilisateurs', UserController::class);
    Route::get('/journaux', [JournalController::class, 'index'])->name('journaux.index');
    Route::get('/parametres', [ParametreController::class, 'index'])->name('parametres.index');
    Route::patch('/parametres', [ParametreController::class, 'update'])->name('parametres.update');

    /** --- 9. ROUTES DE TEST --- **/
    Route::get('/test-welcome-mail', function () {
        $agent = Agent::first() ?: new Agent(['nom_complet' => 'Test User', 'email' => 'test@fcpb.bf']);
        Mail::to('admin@fcpb.bf')->send(new WelcomeAgentMail($agent, 'PASS-TEMP-123'));
        return "Email envoyé !";
    })->name('test.mail');
});