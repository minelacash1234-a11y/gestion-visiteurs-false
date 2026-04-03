<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\AuditLog; 
use App\Models\Utilisateur; 
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;

class AuditController extends Controller
{
    /**
     * Affiche la liste des journaux d'audit avec filtrage dynamique.
     */
    public function index(Request $request)
    {
        // Sécurité : Vérification du rôle admin (FCPB)
        if (Gate::denies('admin-only')) {
            abort(403, 'Action non autorisée.');
        }

        // Chargement de la relation user pour éviter le problème "SYSTÈME"
        $query = AuditLog::with('user')->latest();

        // 1. Filtrage par Utilisateur (Agent FCPB)
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // 2. Filtrage par type d'action
        if ($request->filled('event')) {
            $query->where('action', $request->event);
        }

        // 3. Recherche par mot-clé (Détails, IP, Table)
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('details', 'like', '%' . $request->search . '%')
                  ->orWhere('ip_address', 'like', '%' . $request->search . '%')
                  ->orWhere('table_name', 'like', '%' . $request->search . '%');
            });
        }

        // 4. Filtrage par plage de dates
        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        // Récupération des logs paginés
        $logs = $query->paginate(25)->withQueryString();
        
        // CORRECTION : Tri par 'name' car 'nom' n'existe pas en base
        $users = Utilisateur::orderBy('name')->get(); 
        
        // Récupération dynamique des types d'actions
        $events = AuditLog::select('action')->distinct()->pluck('action');

        return view('admin.audit.index', compact('logs', 'users', 'events'));
    }

    /**
     * Génère le rapport PDF professionnel en format Paysage.
     */
    public function exportPDF(Request $request)
    {
        if (Gate::denies('admin-only')) {
            abort(403);
        }

        $query = AuditLog::with('user')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('event')) {
            $query->where('action', $request->event);
        }

        // Limite de sécurité
        $logs = $query->limit(1000)->get();
        
        // Identification de l'utilisateur pour l'en-tête
        $filteredUser = 'Tous les agents';
        if ($request->filled('user_id')) {
            $user = Utilisateur::find($request->user_id);
            // CORRECTION : Utilisation de 'name' ici aussi
            $filteredUser = $user ? $user->name : 'ID: '.$request->user_id;
        }

        $data = [
            'title'       => "REGISTRE D'AUDIT ET DE TRAÇABILITÉ SÉCURITÉ",
            'date_export' => now()->format('d/m/Y H:i'),
            'logs'        => $logs,
            'company'     => 'FCPB - Faitière des Caisses Populaires du Burkina',
            'filters'     => [
                'user'  => $filteredUser,
                'event' => $request->filled('event') ? str_replace('_', ' ', $request->event) : 'Toutes les actions',
                'periode' => $request->filled('date_debut') ? 'Du '.$request->date_debut.' au '.($request->date_fin ?? now()->format('d/m/Y')) : 'Historique complet'
            ]
        ];

        return Pdf::loadView('admin.audit.pdf', $data)
                  ->setPaper('a4', 'landscape') 
                  ->setWarnings(false)
                  ->download('Audit_FCPB_' . now()->format('Y-m-d_His') . '.pdf');
    }
}