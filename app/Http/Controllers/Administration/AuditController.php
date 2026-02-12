<?php

namespace App\Http\Controllers\Administration; // Corrigé pour correspondre au dossier

use App\Http\Controllers\Controller; // Indispensable si on change de dossier
use App\Models\Audit;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AuditController extends Controller
{
    /**
     * Affiche la liste des logs d'audit avec filtrage.
     */
    public function index(Request $request)
    {
        // 1. Initialisation de la requête avec la relation utilisateur
        $query = Audit::with('user')->latest();

        // 2. Filtrage par utilisateur si sélectionné
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // 3. Filtrage par événement (Created, Updated, Deleted)
        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        // 4. Pagination pour maintenir les performances
        $logs = $query->paginate(20)->withQueryString();
        
        // 5. Récupérer tous les utilisateurs pour le menu déroulant
        $users = User::orderBy('name')->get();

        // Vérification du chemin de la vue : resources/views/admin/audit/index.blade.php
        return view('admin.audit.index', compact('logs', 'users'));
    }

    /**
     * Génère et télécharge le rapport d'audit en format PDF.
     */
    public function exportPDF(Request $request)
    {
        $query = Audit::with('user')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        $logs = $query->get();
        $date = now()->format('d/m/Y H:i');

        $data = [
            'title' => "REGISTRE D'AUDIT ET DE TRAÇABILITÉ SÉCURITÉ",
            'date'  => $date,
            'logs'  => $logs,
            'fcpb'  => 'FCPB - Gestion des Visiteurs'
        ];

        // Génération du PDF en mode paysage
        $pdf = Pdf::loadView('admin.audit.pdf', $data)
                  ->setPaper('a4', 'landscape');

        return $pdf->download('Rapport_Audit_FCPB_' . now()->format('Ymd_His') . '.pdf');
    }
}