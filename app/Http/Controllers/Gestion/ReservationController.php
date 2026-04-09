<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\Agent;
use App\Mail\ReservationConfirmed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ReservationController extends Controller
{
    /**
     * 1. Liste des réservations avec pagination
     */
    public function index()
    {
        $reservations = Reservation::with(['salle', 'user', 'agent'])
            ->orderBy('date_reservation', 'desc')
            ->orderBy('heure_debut', 'desc')
            ->paginate(10);
            
        return view('reservations.index', compact('reservations'));
    }

    /**
     * 2. Formulaire de création
     */
    public function create()
    {
        // On récupère uniquement les salles prêtes à l'emploi
        $salles = Salle::whereNotIn('statut', ['Maintenance', 'Sécurité'])->get();
        
        // On récupère les agents triés pour un affichage propre dans Select2
        $agents = Agent::orderBy('name', 'asc')->get(); 

        if ($salles->isEmpty()) {
            return redirect()->route('salles.index')
                ->with('error', 'Aucune salle disponible pour le moment.');
        }

        return view('reservations.create', compact('salles', 'agents'));
    }

    /**
     * 3. Enregistrement d'une nouvelle réservation
     */
    public function store(Request $request)
    {
        $request->validate([
            'salle_id'         => 'required|exists:salles,id',
            'agent_id'         => 'required|exists:agents,id',
            'nom_visiteur'     => 'required|string|max:255', 
            'date_reservation' => 'required|date|after_or_equal:today',
            'heure_debut'      => 'required|date_format:H:i',
            'heure_fin'        => 'required|date_format:H:i|after:heure_debut',
            'description'      => 'nullable|string|max:500',
        ]);

        // Validation des horaires FCPB (08:00-16:00, Pause 12:30-13:30, Week-end)
        $erreurHoraire = $this->verifierReglesFCPB(
            $request->date_reservation, 
            $request->heure_debut, 
            $request->heure_fin
        );

        if ($erreurHoraire) {
            return back()->withErrors(['heure_debut' => $erreurHoraire])->withInput();
        }

        // Vérification de la disponibilité de la salle
        if (Reservation::existeConflit($request->salle_id, $request->date_reservation, $request->heure_debut, $request->heure_fin)) {
            return back()->withErrors(['salle_id' => '🚫 Cette salle est déjà occupée sur ce créneau.'])->withInput();
        }

        try {
            $reservation = Reservation::create([
                'salle_id'         => $request->salle_id,
                'agent_id'         => $request->agent_id,
                'user_id'          => Auth::id(), 
                'titre'            => strtoupper($request->nom_visiteur),
                'date_reservation' => $request->date_reservation,
                'heure_debut'      => $request->heure_debut,
                'heure_fin'        => $request->heure_fin,
                'description'      => $request->description,
            ]);

            // Notification Mail si l'utilisateur est connecté et possède un email
            if (Auth::user() && Auth::user()->email) {
                try { 
                    Mail::to(Auth::user()->email)->send(new ReservationConfirmed($reservation)); 
                } catch (\Exception $e) { 
                    Log::warning("Mail non envoyé: " . $e->getMessage()); 
                }
            }

            return redirect()->route('reservations.index')
                ->with('success', "Réservation enregistrée avec succès.");

        } catch (\Exception $e) {
            Log::error("Erreur Store Reservation : " . $e->getMessage());
            return back()->with('error', 'Erreur technique lors de l\'enregistrement.')->withInput();
        }
    }

    /**
     * 4. Mise à jour d'une réservation existante
     */
    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'salle_id'         => 'required|exists:salles,id',
            'agent_id'         => 'required|exists:agents,id',
            'nom_visiteur'     => 'required|string|max:255',
            'date_reservation' => 'required|date',
            'heure_debut'      => 'required|date_format:H:i',
            'heure_fin'        => 'required|date_format:H:i|after:heure_debut',
            'description'      => 'nullable|string|max:500',
        ]);

        $erreurHoraire = $this->verifierReglesFCPB($request->date_reservation, $request->heure_debut, $request->heure_fin);
        if ($erreurHoraire) {
            return back()->withErrors(['heure_debut' => $erreurHoraire])->withInput();
        }

        if (Reservation::existeConflit($request->salle_id, $request->date_reservation, $request->heure_debut, $request->heure_fin, $reservation->id)) {
            return back()->withErrors(['salle_id' => '🚫 Créneau indisponible pour cette salle.'])->withInput();
        }

        $reservation->update([
            'salle_id'         => $request->salle_id,
            'agent_id'         => $request->agent_id,
            'titre'            => strtoupper($request->nom_visiteur),
            'date_reservation' => $request->date_reservation,
            'heure_debut'      => $request->heure_debut,
            'heure_fin'        => $request->heure_fin,
            'description'      => $request->description,
        ]);

        return redirect()->route('reservations.index')->with('success', 'Réservation mise à jour avec succès.');
    }

    /**
     * Helper : Validation des horaires spécifiques à l'institution
     */
    private function verifierReglesFCPB($date, $debut, $fin)
    {
        $jourSemaine = date('N', strtotime($date)); // 1 (Lundi) à 7 (Dimanche)

        // 1. Week-end
        if ($jourSemaine >= 6) {
            return "🚫 Le bureau est fermé le Samedi et Dimanche.";
        }

        // 2. Heures d'ouverture (08:00 - 16:00)
        if ($debut < "08:00" || $fin > "16:00") {
            return "🚫 Les réservations sont autorisées uniquement entre 08h00 et 16h00.";
        }

        // 3. Pause déjeuner (12:30 - 13:30)
        if (!($fin <= "12:30" || $debut >= "13:30")) {
            return "🚫 Le créneau chevauche la pause déjeuner (12h30 - 13h30).";
        }

        return null;
    }

    public function show(Reservation $reservation)
    {
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $salles = Salle::whereNotIn('statut', ['Maintenance', 'Sécurité'])->get();
        $agents = Agent::orderBy('name', 'asc')->get();
        return view('reservations.edit', compact('reservation', 'salles', 'agents'));
    }

    public function destroy(Reservation $reservation)
    {
        try {
            $reservation->delete();
            return redirect()->route('reservations.index')->with('success', 'Réservation supprimée.');
        } catch (\Exception $e) {
            Log::error("Erreur suppression : " . $e->getMessage());
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }
}