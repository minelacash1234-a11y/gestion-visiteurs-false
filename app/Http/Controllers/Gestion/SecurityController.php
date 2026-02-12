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
     */
    public function toggleVisiteur(Request $request, $id)
    {
        $visiteur = Visiteur::findOrFail($id);

        DB::transaction(function () use ($visiteur, $request) {
            $nouveauStatut = ($visiteur->statut === 'actif') ? 'bloque' : 'actif';

            $visiteur->update([
                'statut' => $nouveauStatut
            ]);

            VisiteurLog::create([
                'visiteur_id' => $visiteur->id,
                'user_id'     => Auth::id(),
                'action'      => $nouveauStatut,
                'motif'       => $request->input('motif', 'Action effectuée via le répertoire des visiteurs'),
            ]);
        });

        $message = ($visiteur->statut === 'bloque') 
            ? "⚠️ Le visiteur {$visiteur->nom} est désormais sur liste noire."
            : "✅ Le visiteur {$visiteur->nom} a été réhabilité.";

        return back()->with('success', $message);
    }

    /**
     * 2. Affiche les logs d'UN visiteur spécifique (demandé par votre erreur Route)
     */
    public function logs(Visiteur $visiteur)
    {
        // On récupère les logs spécifiques à ce visiteur
        $logs = VisiteurLog::with(['user'])
            ->where('visiteur_id', $visiteur->id)
            ->latest()
            ->paginate(10);

        return view('visiteurs.securite_logs', compact('visiteur', 'logs'));
    }

    /**
     * 3. Affiche le journal d'audit GLOBAL
     */
    public function indexLogs()
    {
        $logs = VisiteurLog::with(['visiteur', 'user'])
            ->latest()
            ->paginate(15);

        return view('gestion.securite.logs', compact('logs'));
    }
}