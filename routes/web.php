<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use App\Models\{RendezVous, Service, Agent};

// Import des Controllers
use App\Http\Controllers\Auth\{LoginController, RegisterController};
use App\Http\Controllers\TableauDeBord\TableauDeBordController;
use App\Http\Controllers\{EntiteController, DirectionController, ServiceController, EvaluationController};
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
| CONFIGURATION NGROK / HTTPS
|--------------------------------------------------------------------------
*/
if (env('APP_ENV') !== 'local' || str_contains(env('APP_URL'), 'ngrok')) {
    URL::forceScheme('https');
}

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

/** ACTIONS VIA EMAIL (SIGNÉES) **/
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

// Authentification (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/login/verify', [LoginController::class, 'showVerifyForm'])->name('login.verify');
    Route::post('/login/verify', [LoginController::class, 'verifyCode'])->name('login.verify.post');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| ESPACE SÉCURISÉ (Authentifié + Statut Actif)
|--------------------------------------------------------------------------
*/

// Ajout du middleware 'check.status' pour bloquer les comptes inactifs en temps réel
Route::middleware(['auth', 'check.status'])->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    /** 1. TABLEAU DE BORD **/
    @Route::get('/tableau-de-bord', [TableauDeBordController::class, 'index'])->name('tableau_de_bord.index');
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

    /*
    |--------------------------------------------------------------------------
    | ZONE SOUMISE AUX HORAIRES (Visites, RDV, Badges)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['check.opening.hours'])->group(function () {

        /** 3. VISITEURS & VISITES **/
        Route::prefix('visiteurs')->name('visiteurs.')->group(function () {
            Route::get('/search', [VisiteurController::class, 'search'])->name('search'); 
            Route::post('/store-ajax', [VisiteurController::class, 'storeAjax'])->name('store.ajax');
            Route::get('/{visiteur}/logs', [SecurityController::class, 'logs'])->name('securite.logs');
            Route::match(['PUT', 'PATCH'], '/{visiteur}/toggle-block', [VisiteurController::class, 'toggleBlock'])->name('toggle-block');
        });
        Route::resource('visiteurs', VisiteurController::class);

        Route::prefix('visites')->name('visites.')->group(function () {
            Route::get('/scan-mode', [VisiteController::class, 'scanMode'])->name('scan-mode'); 
            Route::post('/scan-cloture', [VisiteController::class, 'cloturerParScan'])->name('scan.cloture');
            Route::post('/scan-process', [VisiteController::class, 'processScan'])->name('scan.process'); 
            Route::get('/export-pdf', [VisiteController::class, 'export'])->name('export');
            Route::get('/{id}/evaluation', [VisiteController::class, 'showEvaluation'])->name('evaluation');
            Route::match(['POST', 'PATCH'], '/{id}/cloturer', [VisiteController::class, 'cloturerVisiteManuelle'])->name('cloturer.manuelle');
        });
        Route::resource('visites', VisiteController::class);

        /** 4. MODULE ÉVALUATION **/
        Route::prefix('evaluations')->name('evaluations.')->group(function () {
            Route::get('/', [EvaluationController::class, 'index'])->name('index');
            Route::get('/create', [EvaluationController::class, 'create'])->name('create');
            Route::post('/store', [EvaluationController::class, 'store'])->name('store');
            Route::get('/export-excel', [EvaluationController::class, 'export'])->name('export');
            Route::delete('/{id}', [EvaluationController::class, 'destroy'])->name('destroy');
        });

        /** 5. RENDEZ-VOUS **/
        Route::prefix('rendez-vous')->name('rendez_vous.')->group(function () {
            Route::get('/{rendez_vous}/print', [RendezVousController::class, 'printBadge'])->name('printBadge');
            Route::post('/{rendez_vous}/check-in', [RendezVousController::class, 'checkIn'])->name('checkin');
            Route::post('/{rendez_vous}/check-out', [RendezVousController::class, 'checkOut'])->name('checkout');
        });
        Route::resource('rendez-vous', RendezVousController::class)
            ->names('rendez_vous')
            ->parameters(['rendez-vous' => 'rendez_vous']);

        /** 6. BADGES **/
        Route::prefix('badges')->name('badges.')->group(function () {
            Route::patch('/{badge}/statut', [BadgeController::class, 'updateStatut'])->name('updateStatut');
            Route::post('/perte', [BadgeController::class, 'store_perte'])->name('store_perte');
        });
        Route::resource('badges', BadgeController::class);

    }); // FIN DU GROUPE HORAIRES

    /** 7. LOCAUX & RÉSERVATIONS **/
    Route::prefix('locaux')->name('salles.')->group(function () {
        Route::get('/export-global-pdf', [SalleController::class, 'exportGlobalPDF'])->name('pdf-global');
        Route::get('/{salle}/export-pdf', [SalleController::class, 'exporterPDF'])->name('pdf');
        Route::match(['POST', 'PUT', 'PATCH'], '/{salle}/statut', [SalleController::class, 'updateStatut'])->name('updateStatut');
        Route::post('/{salle}/forcer-liberation', [SalleController::class, 'forcerLiberation'])->name('forcer-liberation');
    });
    Route::resource('locaux', SalleController::class)->names('salles')->parameters(['locaux' => 'salle']);

    Route::resource('reservations-salles', ReservationController::class)
        ->names('reservations')
        ->parameters(['reservations-salles' => 'reservation']);

    /** 8. GESTION DES ALERTES **/
    Route::prefix('gestion-alertes')->name('alertes.')->group(function () {
        Route::get('/', [AlerteController::class, 'index'])->name('index'); 
        Route::get('/diffuser', [AlerteController::class, 'showDiffuserForm'])->name('diffuser');
        Route::post('/envoyer', [AlerteController::class, 'envoyerNotification'])->name('envoyer');
        Route::patch('/{id}/resoudre', [AlerteController::class, 'resoudre'])->name('resoudre');
    });

    /** 9. RAPPORTS **/
    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/', [RapportVisiteController::class, 'index'])->name('index');
        Route::get('/get-services/{direction_id}', function($direction_id) {
            return response()->json(Service::where('direction_id', $direction_id)->orderBy('nom')->get(['id', 'nom']));
        })->name('get-services');
        Route::get('/get-agents/{service_id}', function($service_id) {
            return response()->json(Agent::where('service_id', $service_id)->orderBy('nom_complet')->get(['id', 'nom_complet']));
        })->name('get-agents');

        Route::prefix('visites')->name('visites.')->group(function () {
            Route::get('/journalier', [RapportVisiteController::class, 'journalier'])->name('journalier');
            Route::get('/mensuel', [RapportVisiteController::class, 'mensuel'])->name('mensuel');
            Route::get('/periodique', [RapportVisiteController::class, 'periodique'])->name('periodique');
            Route::get('/export-excel', [RapportVisiteController::class, 'exportExcel'])->name('export.excel');
        });

        Route::prefix('rendez-vous')->name('rendez_vous.')->group(function () {
            Route::get('/journalier', [RapportRendezVousController::class, 'journalier'])->name('journalier');
            Route::get('/mensuel', [RapportRendezVousController::class, 'mensuel'])->name('mensuel');
            Route::get('/periodique', [RapportRendezVousController::class, 'periodique'])->name('periodique');
            Route::get('/export-excel', [RapportRendezVousController::class, 'exportExcel'])->name('export.excel');
        });
    });

    /** 10. ADMINISTRATION **/
    Route::middleware(['can:admin-only'])->prefix('administration')->name('admin.')->group(function () {
        Route::post('utilisateurs/{id}/reset-password', [UtilisateurController::class, 'resetPassword'])->name('utilisateurs.reset-password');
        Route::patch('utilisateurs/{utilisateur}/toggle', [UtilisateurController::class, 'toggle'])->name('utilisateurs.toggle');
        Route::resource('utilisateurs', UtilisateurController::class);

        Route::prefix('audit')->name('audit.')->group(function () {
            Route::get('/', [AuditController::class, 'index'])->name('index');
            Route::get('/export', [AuditController::class, 'exportPDF'])->name('export');
        });

        Route::prefix('parametres')->name('parametres.')->group(function () {
            Route::get('/', [ParametreController::class, 'index'])->name('index');
            Route::patch('/update', [ParametreController::class, 'update'])->name('update');
        });
    });
});