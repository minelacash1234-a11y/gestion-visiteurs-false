<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// 1. IMPORT DES MODELS
use App\Models\RendezVous;

// 2. IMPORT DES CONTROLLERS
use App\Http\Controllers\Auth\{LoginController, RegisterController};
use App\Http\Controllers\TableauDeBord\TableauDeBordController;
use App\Http\Controllers\{EntiteController, DirectionController, ServiceController};
use App\Http\Controllers\Gestion\{
    VisiteurController,
    VisiteController,
    SecurityController,
    RendezVousController,
    AlerteController,
    BadgeController,
    SalleController,
    UtilisateurController,
    ReservationController 
};
use App\Http\Controllers\Administration\{
    AgentController,
    AuditController,
    ParametreController
};
use App\Http\Controllers\Rapports\{RapportVisiteController, RapportRendezVousController};

/*
|--------------------------------------------------------------------------
| ACCÈS PUBLIC & REDIRECTIONS
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check() ? redirect()->route('tableau_de_bord.index') : redirect()->route('login');
});

/** * SECTION DÉCISION AGENT (ACTIONS VIA EMAIL)
 * Respect strict des horaires : 08h-16h / Pause 12h30-13h30 [cite: 2026-02-09]
 */
Route::prefix('rendez-vous/decision')->group(function () {
    Route::get('/statut/{id}/{statut}', [RendezVousController::class, 'updateStatut'])->name('rendez_vous.updateStatut')->middleware('signed'); 
    Route::get('/refus-motif/{id}', [RendezVousController::class, 'formulaireRefus'])->name('rendez_vous.formulaireRefus')->middleware('signed');
    Route::get('/reprogrammer-motif/{id}', [RendezVousController::class, 'formulaireReprogrammation'])->name('rendez_vous.formulaireReprogrammation')->middleware('signed');
    
    Route::post('/refus-valider/{id}', [RendezVousController::class, 'validerRefus'])->name('rendez_vous.validerRefus');
    Route::post('/reprogrammer/{id}', [RendezVousController::class, 'validerReprogrammation'])->name('rendez_vous.validerReprogrammation');

    Route::get('/succes', function(Request $request) {
        return view('gestion.notifications.action_reussie', [
            'statut' => $request->statut,
            'rdv' => RendezVous::findOrFail($request->id)
        ]);
    })->name('action.reussie');
});

// Authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| ESPACE SÉCURISÉ (Authentifié)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /** 1. TABLEAU DE BORD **/
    Route::get('/tableau-de-bord', [TableauDeBordController::class, 'index'])->name('tableau_de_bord.index');
    Route::get('/api/stats-dashboard', [TableauDeBordController::class, 'getStatsAjax'])->name('api.stats');

    /** 2. STRUCTURE ORGANISATIONNELLE **/
    Route::resource('entites', EntiteController::class);
    Route::resource('directions', DirectionController::class);
    Route::resource('services', ServiceController::class);

    /** 3. AGENTS & PERSONNEL **/
    Route::prefix('administration/agents')->name('agents.')->group(function () {
        Route::get('/search-ajax', [AgentController::class, 'search'])->name('search'); 
        Route::get('/details/{agent}', [AgentController::class, 'getDetails'])->name('details');
        Route::get('/{agent}/imprimer-badge', [AgentController::class, 'imprimerBadge'])->name('imprimerBadge');
    });
    Route::resource('administration/agents', AgentController::class)->names('agents');

    /** 4. VISITEURS **/
    Route::prefix('visiteurs')->name('visiteurs.')->group(function () {
        Route::get('/search', [VisiteurController::class, 'search'])->name('search'); 
        Route::post('/store-ajax', [VisiteurController::class, 'storeAjax'])->name('store.ajax');
        Route::get('/{visiteur}/logs', [SecurityController::class, 'logs'])->name('securite.logs');
        Route::patch('/{visiteur}/toggle-block', [VisiteurController::class, 'toggleBlock'])->name('toggle-block');
    });
    Route::resource('visiteurs', VisiteurController::class);

    /** 5. VISITES (CORRECTIF NOM DE ROUTE SCAN) **/
    Route::prefix('visites')->name('visites.')->group(function () {
        Route::get('/scan-mode', [VisiteController::class, 'scanMode'])->name('scan-mode');
        // Correction ici : changement de process_scan vers scan.process pour matcher votre vue
        Route::post('/process-scan', [VisiteController::class, 'processScan'])->name('scan.process');
        Route::patch('/{visite}/terminer', [VisiteController::class, 'cloturerVisiteManuelle'])->name('terminer');
        Route::get('/export-pdf', [VisiteController::class, 'export'])->name('export');
    });
    Route::resource('visites', VisiteController::class);

    /** 6. RENDEZ-VOUS **/
    Route::prefix('rendez-vous')->name('rendez_vous.')->group(function () {
        Route::get('/{rendez_vous}/print', [RendezVousController::class, 'printBadge'])->name('printBadge');
        Route::post('/{rendez_vous}/check-in', [RendezVousController::class, 'checkIn'])->name('checkin');
    });
    Route::resource('rendez-vous', RendezVousController::class)
        ->names('rendez_vous')
        ->parameters(['rendez-vous' => 'rendez_vous']);

    /** 7. LOGISTIQUE & SALLES **/
    Route::patch('badges/{badge}/statut', [BadgeController::class, 'updateStatut'])->name('badges.updateStatut');
    Route::resource('badges', BadgeController::class)->names('badges');

    Route::prefix('locaux')->name('salles.')->group(function () {
        Route::get('/export-global-pdf', [SalleController::class, 'exportGlobalPDF'])->name('pdf-global');
        Route::get('/{salle}/export-pdf', [SalleController::class, 'exporterPDF'])->name('pdf');
        Route::post('/{salle}/statut', [SalleController::class, 'updateStatut'])->name('updateStatut');
        Route::post('/{salle}/forcer-liberation', [SalleController::class, 'forcerLiberation'])->name('forcer-liberation');
    });
    Route::resource('locaux', SalleController::class)
        ->names('salles')
        ->parameters(['locaux' => 'salle']);

    /** 8. RÉSERVATIONS **/
    Route::prefix('reservations-salles')->name('reservations.')->group(function () {
        Route::get('/', [ReservationController::class, 'index'])->name('index'); 
        Route::get('/creer', [ReservationController::class, 'create'])->name('create');
        Route::post('/enregistrer', [ReservationController::class, 'store'])->name('store');
        Route::delete('/{id}', [ReservationController::class, 'destroy'])->name('destroy');
    });

    /** 9. ALERTES & RAPPORTS **/
    Route::prefix('alertes')->name('alertes.')->group(function () {
        Route::get('/diffuser', [AlerteController::class, 'showDiffuserForm'])->name('diffuser');
        Route::post('/envoyer', [AlerteController::class, 'envoyerNotification'])->name('envoyer');
        Route::patch('/{alerte}/resoudre', [AlerteController::class, 'resoudre'])->name('resoudre');
    });
    Route::resource('alertes', AlerteController::class)->only(['index', 'show']);

    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/', [RapportVisiteController::class, 'index'])->name('index'); 
        Route::prefix('visites')->name('visites.')->group(function () {
            Route::get('/journalier', [RapportVisiteController::class, 'journalier'])->name('journalier');
            Route::get('/mensuel', [RapportVisiteController::class, 'mensuel'])->name('mensuel');
            Route::get('/export-excel', [RapportVisiteController::class, 'exportExcel'])->name('export.excel');
        });
        Route::prefix('rendez-vous')->name('rendezvous.')->group(function () {
            Route::get('/', [RapportRendezVousController::class, 'index_rdv'])->name('index_rdv');
            Route::get('/journalier', [RapportRendezVousController::class, 'journalier'])->name('journalier');
            Route::get('/mensuel', [RapportRendezVousController::class, 'mensuel'])->name('mensuel');
            Route::get('/export-excel', [RapportRendezVousController::class, 'export'])->name('export.excel');
        });
    });

    /** 10. ADMINISTRATION **/
    Route::middleware(['can:admin-only'])->group(function () {
        Route::resource('utilisateurs', UtilisateurController::class);
        Route::prefix('audit')->name('audit.')->group(function () {
            Route::get('/', [AuditController::class, 'index'])->name('index');
            Route::get('/export', [AuditController::class, 'exportPDF'])->name('export');
        });
        Route::get('/parametres', [ParametreController::class, 'index'])->name('parametres.index');
        Route::patch('/parametres', [ParametreController::class, 'update'])->name('parametres.update');
    });
});