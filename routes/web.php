<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\RendezVous;

// Import des Controllers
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
| ACCÈS PUBLIC & SESSION
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check() ? redirect()->route('tableau_de_bord.index') : redirect()->route('login');
});

Route::get('/refresh-csrf', function() {
    return response()->json(['token' => csrf_token()]);
})->name('refresh.csrf');

<<<<<<< HEAD
/** ACTIONS VIA EMAIL **/
=======
/** ACTIONS VIA EMAIL (Notifications rendez_vous_notification.blade.php) **/
>>>>>>> 483820c (Mise à jour 02/03/2026)
Route::prefix('rendez-vous/decision')->group(function () {
    Route::get('/statut/{id}/{statut}', [RendezVousController::class, 'updateStatut'])->name('rendez_vous.updateStatut')->middleware('signed'); 
    Route::get('/refus-motif/{id}', [RendezVousController::class, 'formulaireRefus'])->name('rendez_vous.formulaireRefus')->middleware('signed');
    Route::get('/reprogrammer-motif/{id}', [RendezVousController::class, 'formulaireReprogrammation'])->name('rendez_vous.formulaireReprogrammation')->middleware('signed');
    
    Route::post('/refus-valider/{id}', [RendezVousController::class, 'validerRefus'])->name('rendez_vous.validerRefus');
    Route::post('/reprogrammer/{id}', [RendezVousController::class, 'validerReprogrammation'])->name('rendez_vous.validerReprogrammation');

    Route::get('/succes', function(Request $request) {
        return view('gestion.notifications.action_reussie', [
            'statut' => $request->statut,
            'rdv' => $request->id ? RendezVous::find($request->id) : null,
            'date' => now()->format('d/m/Y H:i')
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

    /** 2. STRUCTURE & PERSONNEL **/
    Route::resource('entites', EntiteController::class);
    Route::resource('directions', DirectionController::class);
    Route::resource('services', ServiceController::class);

    Route::prefix('administration/agents')->name('agents.')->group(function () {
        Route::get('/search-ajax', [AgentController::class, 'search'])->name('search'); 
        Route::get('/details/{agent}', [AgentController::class, 'getDetails'])->name('details');
        Route::get('/{agent}/imprimer-badge', [AgentController::class, 'imprimerBadge'])->name('imprimerBadge');
    });
    Route::resource('administration/agents', AgentController::class)->names('agents');

    /** 3. VISITEURS & VISITES **/
    Route::prefix('visiteurs')->name('visiteurs.')->group(function () {
        Route::get('/search', [VisiteurController::class, 'search'])->name('search'); 
        Route::post('/store-ajax', [VisiteurController::class, 'storeAjax'])->name('store.ajax');
        Route::get('/{visiteur}/logs', [SecurityController::class, 'logs'])->name('securite.logs');
        Route::patch('/{visiteur}/toggle-block', [VisiteurController::class, 'toggleBlock'])->name('toggle-block');
    });
    Route::resource('visiteurs', VisiteurController::class);

    Route::prefix('visites')->name('visites.')->group(function () {
<<<<<<< HEAD
        // Double déclaration pour assurer la compatibilité avec toutes les vues
        Route::get('/scan-mode', [VisiteController::class, 'scanMode'])->name('scan-mode'); 
        Route::get('/scan-mode-alt', [VisiteController::class, 'scanMode'])->name('scan_mode'); 
        
        // CORRECTION CRUCIALE : On utilise le nom process-scan attendu par l'erreur 500
=======
        Route::get('/scan-mode', [VisiteController::class, 'scanMode'])->name('scan-mode'); 
        Route::get('/scan-mode-alt', [VisiteController::class, 'scanMode'])->name('scan_mode'); 
        
>>>>>>> 483820c (Mise à jour 02/03/2026)
        Route::post('/process-scan', [VisiteController::class, 'processScan'])->name('process-scan'); 
        Route::post('/process-legacy', [VisiteController::class, 'processScan'])->name('scan.process'); 
        
        Route::patch('/{visite}/terminer', [VisiteController::class, 'cloturerVisiteManuelle'])->name('terminer');
        Route::get('/export-pdf', [VisiteController::class, 'export'])->name('export');
    });
    Route::resource('visites', VisiteController::class);

    /** 4. RENDEZ-VOUS **/
    Route::prefix('rendez-vous')->name('rendez_vous.')->group(function () {
        Route::get('/{rendez_vous}/print', [RendezVousController::class, 'printBadge'])->name('printBadge');
        Route::post('/{rendez_vous}/check-in', [RendezVousController::class, 'checkIn'])->name('checkin');
        Route::post('/{rendez_vous}/check-out', [RendezVousController::class, 'checkOut'])->name('checkout');
    });
    Route::resource('rendez-vous', RendezVousController::class)
        ->names('rendez_vous')
        ->parameters(['rendez-vous' => 'rendez_vous']);

    /** 5. LOGISTIQUE & SALLES **/
    Route::prefix('badges')->name('badges.')->group(function () {
        Route::patch('/{badge}/statut', [BadgeController::class, 'updateStatut'])->name('updateStatut');
        Route::post('/perte', [BadgeController::class, 'store_perte'])->name('store_perte');
    });
    Route::resource('badges', BadgeController::class);

    Route::prefix('locaux')->name('salles.')->group(function () {
        Route::get('/export-global-pdf', [SalleController::class, 'exportGlobalPDF'])->name('pdf-global');
        Route::get('/{salle}/export-pdf', [SalleController::class, 'exporterPDF'])->name('pdf');
        Route::post('/{salle}/statut', [SalleController::class, 'updateStatut'])->name('updateStatut');
        Route::post('/{salle}/forcer-liberation', [SalleController::class, 'forcerLiberation'])->name('forcer-liberation');
    });
    Route::resource('locaux', SalleController::class)->names('salles')->parameters(['locaux' => 'salle']);

    Route::resource('reservations-salles', ReservationController::class)
        ->names('reservations')
        ->parameters(['reservations-salles' => 'reservation']);

    /** 6. SÉCURITÉ & ALERTES **/
    Route::prefix('gestion-alertes')->name('alertes.')->group(function () {
        Route::get('/', [AlerteController::class, 'index'])->name('index'); 
        Route::get('/diffuser', [AlerteController::class, 'showDiffuserForm'])->name('diffuser');
        Route::post('/envoyer', [AlerteController::class, 'envoyerNotification'])->name('envoyer');
        Route::patch('/{id}/resoudre', [AlerteController::class, 'resoudre'])->name('resoudre');
    });

    /** 7. RAPPORTS (Structure Verte & Blanche) **/
    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/', [RapportVisiteController::class, 'index'])->name('index'); 
        
        Route::prefix('visites')->name('visites.')->group(function () {
            Route::get('/journalier', [RapportVisiteController::class, 'journalier'])->name('journalier');
            Route::get('/mensuel', [RapportVisiteController::class, 'mensuel'])->name('mensuel');
            Route::get('/periodique', [RapportVisiteController::class, 'periodique'])->name('periodique');
            Route::get('/export-excel', [RapportVisiteController::class, 'exportExcel'])->name('export.excel');
        });

        Route::prefix('rendez-vous')->name('rendez_vous.')->group(function () {
            Route::get('/', [RapportRendezVousController::class, 'index_rdv'])->name('index_rdv');
            Route::get('/journalier', [RapportRendezVousController::class, 'journalier'])->name('journalier');
            Route::get('/mensuel', [RapportRendezVousController::class, 'mensuel'])->name('mensuel');
            Route::get('/periodique', [RapportRendezVousController::class, 'periodique'])->name('periodique');
<<<<<<< HEAD
            Route::get('/export-excel', [RapportRendezVousController::class, 'export'])->name('export.excel');
=======
            // Correction ici pour correspondre au bouton export dans la vue périodique
            Route::get('/export-excel', [RapportRendezVousController::class, 'exportExcel'])->name('export.excel');
>>>>>>> 483820c (Mise à jour 02/03/2026)
        });
    });

    /** 8. ADMINISTRATION **/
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