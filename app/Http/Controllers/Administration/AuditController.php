<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Audit;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;

class AuditController extends Controller
{
    /**
     * Affiche la liste des journaux d'audit avec filtrage.
     */
    public function index(Request $request)
    {
        // Sécurité supplémentaire au cas où le middleware n'est pas activé
        if (Gate::denies('admin-only')) {
            abort(403, 'Action non autorisée.');
        }

        $query = Audit::with('user')->latest();

        // Filtrage par Utilisateur
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filtrage par type d'événement (created, updated, deleted)
        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        // Filtrage par plage de dates (Optionnel mais recommandé pour l'audit)
        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        // Récupération avec pagination en conservant les filtres dans l'URL
        $logs = $query->paginate(20)->withQueryString();
        
        // Liste des utilisateurs pour le menu déroulant du filtre
        $users = User::orderBy('name')->get();

        return view('admin.audit.index', compact('logs', 'users'));
    }

    /**
     * Génère et télécharge le rapport PDF des audits filtrés.
     */
    public function exportPDF(Request $request)
    {
        if (Gate::denies('admin-only')) {
            abort(403);
        }

        // On applique les mêmes filtres que l'index pour que l'export corresponde à ce que l'utilisateur voit
        $query = Audit::with('user')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        // Limiter l'export pour éviter les crashs mémoires si trop de données
        // On récupère les 500 derniers logs si aucun filtre n'est mis, ou tous si filtré.
        $logs = $query->limit(1000)->get();
        
        $data = [
            'title'       => "REGISTRE D'AUDIT ET DE TRAÇABILITÉ SÉCURITÉ",
            'date_export' => now()->format('d/m/Y H:i'),
            'logs'        => $logs,
            'company'     => 'FCPB - Gestion des Visiteurs',
            'filters'     => [
                'user'  => $request->filled('user_id') ? User::find($request->user_id)->name : 'Tous',
                'event' => $request->filled('event') ? strtoupper($request->event) : 'Toutes les actions'
            ]
        ];

        // On utilise 'landscape' (paysage) car les tableaux d'audit sont souvent larges
        $pdf = Pdf::loadView('admin.audit.pdf', $data)
                  ->setPaper('a4', 'landscape')
                  ->setWarnings(false);

        return $pdf->download('Audit_FCPB_' . now()->format('Y-m-d_His') . '.pdf');
    }
}