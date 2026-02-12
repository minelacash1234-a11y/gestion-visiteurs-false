<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\RendezVous;

// 1. AUTHENTIFICATION
use App\Http\Controllers\Auth\{LoginController, RegisterController};

// 2. TABLEAU DE BORD
use App\Http\Controllers\TableauDeBord\TableauDeBordController;

// 3. GESTION MÉTIER
use App\Http\Controllers\Gestion\{
    VisiteurController,
    VisiteController,
    SecurityController,
    RendezVousController,
    AlerteController,
    BadgeController,
    SalleController
};

// 4. ADMINISTRATION & RAPPORTS
use App\Http\Controllers\Administration\{
    UserController,
    ParametreController,
    AgentController,
    AuditController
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

/** * SECTION DÉCISION AGENT (LIENS DANS LES EMAILS)
 * Note : Utilisation de middleware 'signed' pour la sécurité des liens envoyés par mail
 */
Route::prefix('rendez-vous/decision')->group(function () {
    
    // Actions rapides (Accepter/Confirmer)
    Route::get('/statut/{id}/{statut}', [RendezVousController::class, 'updateStatut'])
        ->name('rendez_vous.updateStatut')
        ->middleware('signed'); 

    // Formulaires de saisie (Refus et Reprogrammation)
    Route::get('/refus-motif/{id}', [RendezVousController::class, 'formulaireRefus'])
        ->name('rendez_vous.formulaireRefus')
        ->middleware('signed');

    Route::get('/reprogrammer-motif/{id}', [RendezVousController::class, 'formulaireReprogrammation'])
        ->name('rendez_vous.formulaireReprogrammation')
        ->middleware('signed');

    // Validation des formulaires (POST)
    Route::post('/refus-valider/{id}', [RendezVousController::class, 'validerRefus'])
        ->name('rendez_vous.validerRefus');

    Route::post('/reprogrammer/{id}', [RendezVousController::class, 'validerReprogrammation'])
        ->name('rendez_vous.validerReprogrammation');

    // Page de confirmation finale après action
    Route::get('/succes', function(Request $request) {
        return view('Gestion.notifications.action_reussie', [
            'statut' => $request->statut,
            'rdv' => RendezVous::find($request->id)
        ]);
    })->name('action.reussie');
});

// Authentification (Invités)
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

    /** 2. AGENTS & PERSONNEL **/
    Route::prefix('administration/agents')->name('agents.')->group(function () {
        Route::get('/search', [AgentController::class, 'search'])->name('search');
        Route::get('/details/{agent}', [AgentController::class, 'getDetails'])->name('details');
        Route::get('/{agent}/imprimer-badge', [AgentController::class, 'imprimerBadge'])->name('imprimerBadge');
    });
    Route::resource('administration/agents', AgentController::class)->names('agents');

    /** 3. VISITEURS **/
    Route::prefix('visiteurs')->name('visiteurs.')->group(function () {
        Route::get('/search', [VisiteurController::class, 'search'])->name('search');
        Route::get('/{visiteur}/logs', [SecurityController::class, 'logs'])->name('securite.logs');
        Route::patch('/{visiteur}/toggle-block', [VisiteurController::class, 'toggleBlock'])->name('toggle-block');
        Route::post('/store-ajax', [VisiteurController::class, 'storeAjax'])->name('store.ajax');
    });
    Route::resource('visiteurs', VisiteurController::class);

    /** 4. VISITES (Flux réel) **/
    Route::prefix('visites')->name('visites.')->group(function () {
        Route::get('/scan-mode', [VisiteController::class, 'scanMode'])->name('scan-mode');
        Route::post('/scan-process', [VisiteController::class, 'processScan'])->name('scan-process');
        Route::get('/export-pdf', [VisiteController::class, 'export'])->name('export');
        Route::patch('/{visite}/terminer', [VisiteController::class, 'terminer'])->name('terminer');
        Route::patch('/{visite}/annuler', [VisiteController::class, 'annuler'])->name('annuler');
    });
    Route::resource('visites', VisiteController::class);

    /** 5. RENDEZ-VOUS (Planification) **/
    Route::prefix('rendez-vous')->name('rendez_vous.')->group(function () {
        Route::get('/{rendez_vous}/print', [RendezVousController::class, 'printBadge'])->name('printBadge');
        Route::post('/{rendez_vous}/check-in', [RendezVousController::class, 'checkIn'])->name('checkin');
        Route::post('/{rendez_vous}/check-out', [RendezVousController::class, 'checkOut'])->name('checkout');
    });
    Route::resource('rendez-vous', RendezVousController::class)
        ->names('rendez_vous')
        ->parameters(['rendez-vous' => 'rendez_vous']);

    /** 6. LOGISTIQUE (Badges & Locaux) **/
    Route::patch('badges/{badge}/statut', [BadgeController::class, 'updateStatut'])->name('badges.updateStatut');
    Route::resource('badges', BadgeController::class)->names('badges');

    Route::prefix('locaux')->group(function () {
        Route::get('/export-global-pdf', [SalleController::class, 'exportGlobalPDF'])->name('salles.pdf-global');
        Route::patch('/{salle}/statut', [SalleController::class, 'updateStatut'])->name('salles.updateStatut');
        Route::post('/{salle}/forcer-liberation', [SalleController::class, 'forcerLiberation'])->name('salles.forcer-liberation');
    });
    Route::resource('locaux', SalleController::class)->names('salles')->parameters(['locaux' => 'salle']);

    /** 7. ALERTES **/
    Route::prefix('alertes')->name('alertes.')->group(function () {
        Route::get('/diffuser', [AlerteController::class, 'showDiffuserForm'])->name('diffuser');
        Route::post('/envoyer', [AlerteController::class, 'envoyerNotification'])->name('envoyer');
        Route::patch('/{alerte}/resoudre', [AlerteController::class, 'resoudre'])->name('resoudre');
    });
    Route::resource('alertes', AlerteController::class)->only(['index', 'show']);

    /** 8. RAPPORTS **/
    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/', [RapportVisiteController::class, 'index'])->name('index'); 
        
        Route::prefix('visites')->name('visites.')->group(function () {
            Route::get('/journalier', [RapportVisiteController::class, 'journalier'])->name('journalier');
            Route::get('/mensuel', [RapportVisiteController::class, 'mensuel'])->name('mensuel');
            Route::get('/export-excel', [RapportVisiteController::class, 'exportExcel'])->name('export.excel');
        });

        Route::prefix('rendez-vous')->name('rendezvous.')->group(function () {
            Route::get('/', [RapportRendezVousController::class, 'index'])->name('index_rdv');
            Route::get('/journalier', [RapportRendezVousController::class, 'journalier'])->name('journalier');
            Route::get('/mensuel', [RapportRendezVousController::class, 'mensuel'])->name('mensuel');
            Route::get('/export-excel', [RapportRendezVousController::class, 'export'])->name('export.excel');
        });
    });

    /** 9. ADMINISTRATION (Rôles restreints) **/
    Route::middleware(['can:admin-only'])->group(function () {
        Route::resource('utilisateurs', UserController::class);
        Route::get('/audit-logs', [AuditController::class, 'index'])->name('audit.index');
        Route::get('/audit-logs/export', [AuditController::class, 'exportPDF'])->name('audit.export.pdf');
        Route::get('/parametres', [ParametreController::class, 'index'])->name('parametres.index');
        Route::patch('/parametres', [ParametreController::class, 'update'])->name('parametres.update');
    });
});