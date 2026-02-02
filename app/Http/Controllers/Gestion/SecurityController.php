<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Visiteur;
use App\Models\VisiteurLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SecurityController extends Controller
{
    /**
     * 1. Toggle le statut du visiteur (Actif <-> Bloqué)
     * Enregistre également une trace dans la table visiteur_logs.
     */
    public function toggleVisiteur(Request $request, $id)
    {
        // Récupération du visiteur ou erreur 404
        $visiteur = Visiteur::findOrFail($id);

        // Utilisation d'une transaction pour garantir que le log est créé 
        // SEULEMENT si le statut est mis à jour (et vice versa).
        DB::transaction(function () use ($visiteur, $request) {
            
            // Déterminer le nouveau statut
            $nouveauStatut = ($visiteur->statut === 'actif') ? 'bloque' : 'actif';

            // Mise à jour du visiteur
            $visiteur->update([
                'statut' => $nouveauStatut
            ]);

            // Création du log de sécurité
            VisiteurLog::create([
                'visiteur_id' => $visiteur->id,
                'user_id'     => Auth::id(), // L'agent connecté
                'action'      => $nouveauStatut,
                'motif'       => $request->input('motif', 'Action effectuée via le répertoire des visiteurs'),
            ]);
        });

        // Préparation du message flash
        $message = ($visiteur->statut === 'bloque') 
            ? "⚠️ Le visiteur {$visiteur->nom} est désormais sur liste noire."
            : "✅ Le visiteur {$visiteur->nom} a été réhabilité.";

        return back()->with('success', $message);
    }

    /**
     * 2. Affiche le journal d'audit de sécurité
     */
    public function indexLogs()
    {
        // On récupère les logs avec 'eager loading' pour éviter les requêtes N+1
        $logs = VisiteurLog::with(['visiteur', 'user'])
            ->latest() // Du plus récent au plus ancien
            ->paginate(15);

        return view('gestion.securite.logs', compact('logs'));
    }
}