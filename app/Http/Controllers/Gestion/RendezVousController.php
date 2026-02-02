<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\{RendezVous, Visite, Visiteur};
use App\Mail\NotificationRendezVous;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\{DB, Mail, Log, Storage};
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class RendezVousController extends Controller
{
    /**
     * 1. Liste principale avec filtres et statistiques.
     */
    public function index(Request $request)
    {
        $query = RendezVous::with(['visiteur']);

        // Recherche par nom, prénom ou téléphone
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('visiteur', function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('statut')) $query->where('statut', $request->statut);
        if ($request->filled('priorite')) $query->where('priorite', $request->priorite);
        
        $date = $request->get('date', Carbon::today()->toDateString());
        
        $query->where(function($q) use ($date) {
            $q->whereDate('date_prevue', $date)
              ->orWhereDate('date_rendez_vous', $date);
        });

        $rendezVous = $query->orderBy('heure_debut', 'asc')->paginate(15)->withQueryString();

        $stats = [
            'total'      => RendezVous::whereDate('date_prevue', $date)->orWhereDate('date_rendez_vous', $date)->count(),
            'honores'    => RendezVous::whereIn('statut', ['en_cours', 'termine'])
                                    ->where(fn($q) => $q->whereDate('date_prevue', $date)->orWhereDate('date_rendez_vous', $date))
                                    ->count(),
            'en_attente' => RendezVous::where('statut', 'en_attente')
                                    ->where(fn($q) => $q->whereDate('date_prevue', $date)->orWhereDate('date_rendez_vous', $date))
                                    ->count(),
        ];

        return view('rendez_vous.index', compact('rendezVous', 'stats', 'date'));
    }

    /**
     * 2. Planification d'un rendez-vous.
     */
    public function store(Request $request)
    {
        // Validation stricte
        $validated = $request->validate([
            'visiteur_id' => 'required|exists:visiteurs,id',
            'nom_hote'    => 'required|string|max:255', 
            'email_hote'  => 'required|email', 
            'objet'       => 'required|string|max:255',
            'date_prevue' => 'required|date',
            'heure_debut' => 'required',
            'priorite'    => 'required|in:Normale,Urgente,Très urgente',
            'batiment'    => 'nullable|string',
            'salle_bureau'=> 'nullable|string',
            'notes'       => 'nullable|string',
        ]);

        try {
            // Utilisation d'une variable pour récupérer l'objet créé
            $rdv = null;

            DB::transaction(function () use ($validated, &$rdv) {
                $rdv = RendezVous::create([
                    'visiteur_id'      => $validated['visiteur_id'],
                    'nom_hote'         => $validated['nom_hote'],
                    'email_hote'       => $validated['email_hote'],
                    'objet'            => $validated['objet'],
                    'date_prevue'      => $validated['date_prevue'],
                    'date_rendez_vous' => $validated['date_prevue'],
                    'heure_debut'      => $validated['heure_debut'],
                    'priorite'         => $validated['priorite'],
                    'batiment'         => $validated['batiment'],
                    'salle_bureau'     => $validated['salle_bureau'],
                    'notes'            => $validated['notes'],
                    'statut'           => 'en_attente',
                ]);
            });

            // Si le RDV a été créé, on gère l'email APRES la transaction
            if ($rdv) {
                $mailStatus = "";
                try {
                    Mail::to($rdv->email_hote)->send(new NotificationRendezVous($rdv));
                    $mailStatus = " Un email de notification a été envoyé.";
                } catch (\Exception $e) {
                    Log::warning("Email non envoyé pour RDV #{$rdv->id} : " . $e->getMessage());
                    $mailStatus = " (Note: L'hôte n'a pas reçu le mail suite à un problème de connexion).";
                }

                $nomVisiteur = $rdv->visiteur->nom ?? 'Visiteur';
                return redirect()->route('rendez_vous.index')
                    ->with('success', "Le rendez-vous pour {$nomVisiteur} a été enregistré avec succès." . $mailStatus);
            }

        } catch (\Exception $e) {
            Log::error("Erreur critique création RDV : " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
        }
    }

    /**
     * 3. Check-in (Entrée du visiteur)
     */
    public function checkIn(Request $request, $id)
    {
        $request->validate(['badge_numero' => 'required|string']);

        try {
            DB::beginTransaction();
            $rdv = RendezVous::with('visiteur')->findOrFail($id);

            if ($rdv->statut !== 'confirme') {
                return back()->with('error', 'L\'entrée est impossible : le RDV doit d\'abord être "confirmé" par l\'hôte.');
            }

            // Dossier pour les QR Codes
            $folder = 'visiteurs/qrcodes';
            if (!Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->makeDirectory($folder, 0755, true);
            }

            $qrPath = $folder . '/qr_' . $rdv->id . '_' . time() . '.png';
            $qrContent = "RDV-ID: {$rdv->id} | Visiteur: {$rdv->visiteur->nom} | Hôte: {$rdv->nom_hote}";
            
            $imageQR = QrCode::format('png')->size(300)->margin(1)->generate($qrContent);
            Storage::disk('public')->put($qrPath, $imageQR);

            $rdv->update([
                'statut' => 'en_cours',
                'date_entree' => now(),
                'badge_numero' => $request->badge_numero,
                'qr_code_path' => $qrPath 
            ]);

            Visite::create([
                'visiteur_id'    => $rdv->visiteur_id,
                'user_id'        => auth()->id(),
                'agent_visite'   => $rdv->nom_hote,
                'motif'          => $rdv->objet,
                'heure_entree'   => now(),
                'statut'         => 'en_cours',
                'numero_badge'   => $request->badge_numero,
                'service_visite' => $rdv->batiment ?? 'Accueil',
                'rendez_vous_id' => $rdv->id 
            ]);

            DB::commit();
            return redirect()->route('rendez_vous.show', $rdv->id)->with('success', 'Entrée enregistrée et badge généré.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur Check-in : " . $e->getMessage());
            return back()->with('error', 'Erreur technique lors de l\'entrée : ' . $e->getMessage());
        }
    }

    /**
     * 4. Check-out (Sortie du visiteur)
     */
    public function checkOut($id)
    {
        try {
            DB::beginTransaction();
            $rdv = RendezVous::findOrFail($id);
            $rdv->update(['statut' => 'termine']);

            Visite::where('rendez_vous_id', $rdv->id)
                  ->where('statut', 'en_cours')
                  ->update([
                      'heure_sortie' => now(),
                      'statut' => 'termine'
                  ]);

            DB::commit();
            return redirect()->route('rendez_vous.index')->with('success', 'Le visiteur a été marqué comme sorti.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la validation de la sortie.');
        }
    }

    public function updateStatut($id, $statut)
    {
        $rdv = RendezVous::findOrFail($id);
        if (!in_array($statut, ['confirme', 'refuse'])) abort(404);
        
        $rdv->update(['statut' => $statut]);

        return view('rendez_vous.statut_updated', [
            'rdv' => $rdv,
            'statut' => $statut,
            'message' => ($statut === 'confirme') ? "Rendez-vous confirmé." : "Rendez-vous refusé."
        ]);
    }

    public function show($id)
    {
        $rdv = RendezVous::with(['visiteur'])->findOrFail($id);
        return view('rendez_vous.show', compact('rdv'));
    }

    public function printBadge($id)
    {
        $rdv = RendezVous::with('visiteur')->findOrFail($id);
        if (!$rdv->qr_code_path) {
            return back()->with('error', 'Veuillez d\'abord valider l\'entrée pour imprimer le badge.');
        }
        return view('rendez_vous.badge_print', compact('rdv'));
    }

    public function destroy($id)
    {
        $rdv = RendezVous::findOrFail($id);
        if($rdv->qr_code_path && Storage::disk('public')->exists($rdv->qr_code_path)) {
            Storage::disk('public')->delete($rdv->qr_code_path);
        }
        $rdv->delete();
        return back()->with('success', 'Rendez-vous supprimé définitivement.');
    }
}