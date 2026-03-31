<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Audit;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;

class AuditController extends Controller
{
    /**
     * Affiche la liste des journaux d'audit avec filtrage.
     */
    public function index(Request $request)
    {
        if (Gate::denies('admin-only')) {
            abort(403, 'Action non autorisée.');
        }

        $query = Audit::with('user')->latest();

        // Filtrage par Utilisateur
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filtrage par type d'événement
        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        // Filtrage par plage de dates
        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        $logs = $query->paginate(20)->withQueryString();
        
        // --- CORRECTION ANTI-ERREUR SQL ---
        // On récupère les colonnes réelles de la table users pour choisir la bonne pour le tri
        $columns = Schema::getColumnListing('users');
        $sortColumn = 'id'; // Par défaut

        if (in_array('nom', $columns)) {
            $sortColumn = 'nom';
        } elseif (in_array('name', $columns)) {
            $sortColumn = 'name';
        } elseif (in_array('username', $columns)) {
            $sortColumn = 'username';
        } elseif (in_array('email', $columns)) {
            $sortColumn = 'email';
        }

        $users = User::orderBy($sortColumn)->get(); 

        return view('admin.audit.index', compact('logs', 'users'));
    }

    /**
     * Génère et télécharge le rapport PDF.
     */
    public function exportPDF(Request $request)
    {
        if (Gate::denies('admin-only')) {
            abort(403);
        }

        $query = Audit::with('user')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        $logs = $query->limit(1000)->get();
        
        $filteredUserName = 'Tous';
        if ($request->filled('user_id')) {
            $user = User::find($request->user_id);
            if ($user) {
                // Utilisation de la même logique dynamique pour le nom
                $filteredUserName = $user->nom ?? $user->name ?? $user->username ?? $user->email ?? 'ID: '.$user->id;
            }
        }

        $data = [
            'title'       => "REGISTRE D'AUDIT ET DE TRAÇABILITÉ SÉCURITÉ",
            'date_export' => now()->format('d/m/Y H:i'),
            'logs'        => $logs,
            'company'     => 'FCPB - Gestion des Visiteurs',
            'filters'     => [
                'user'  => $filteredUserName,
                'event' => $request->filled('event') ? strtoupper($request->event) : 'Toutes les actions'
            ]
        ];

        return Pdf::loadView('admin.audit.pdf', $data)
                  ->setPaper('a4', 'landscape')
                  ->setWarnings(false)
                  ->download('Audit_FCPB_' . now()->format('Y-m-d_His') . '.pdf');
    }
}