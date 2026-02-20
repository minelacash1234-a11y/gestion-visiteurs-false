<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Salle;
use App\Mail\ReservationConfirmed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ReservationController extends Controller
{
    /**
     * 1. Liste des réservations (Planning des Salles)
     * Aligné avec l'interface : Colonnes 1 à 6
     */
    public function index()
    {
        // On charge les relations 'salle' (col 2) et 'user' (col 4)
        $reservations = Reservation::with(['salle', 'user'])
            ->orderBy('date_reservation', 'asc')
            ->orderBy('heure_debut', 'asc')
            ->paginate(10);
            
        return view('reservations.index', compact('reservations'));
    }

    /**
     * 2. Formulaire de création
     */
    public function create()
    {
        // Filtrage des salles opérationnelles pour la sélection (Col 2)
        $salles = Salle::whereNotIn('statut', ['Maintenance', 'Sécurité'])->get();

        if ($salles->isEmpty()) {
            return redirect()->route('salles.index')
                ->with('error', 'Aucune salle disponible pour le moment.');
        }

        return view('reservations.create', compact('salles'));
    }

    /**
     * 3. Enregistrement avec filtrage institutionnel [cite: 2026-02-09]
     */
    public function store(Request $request)
    {
        $request->validate([
            'salle_id'         => 'required|exists:salles,id',
            'nom_visiteur'     => 'required|string|max:255', // Mappé sur titre (Col 1)
            'date_reservation' => 'required|date|after_or_equal:today',
            'heure_debut'      => 'required|date_format:H:i',
            'heure_fin'        => 'required|date_format:H:i|after:heure_debut',
            'description'      => 'nullable|string|max:500',
        ]);

        $date = $request->date_reservation;
        $debut = $request->heure_debut;
        $fin = $request->heure_fin;
        $carbonDate = Carbon::parse($date);

        // --- VALIDATIONS DES CONTRAINTES ---

        // A. Week-end (Fermé)
        if ($carbonDate->isWeekend()) {
            return back()->withErrors(['date_reservation' => "🚫 Fermé : personne n'est au travail le samedi et le dimanche."])->withInput();
        }

        // B. Amplitude (08:00 - 16:00)
        if ($debut < "08:00" || $fin > "16:00") {
            return back()->withErrors(['heure_debut' => "🚫 Hors service : les bureaux ferment à 16h00."])->withInput();
        }

        // C. Pause Déjeuner (12:30 - 13:30)
        if ($debut < "13:30" && $fin > "12:30") {
            return back()->withErrors(['heure_debut' => "🚫 Pause déjeuner : aucun rendez-vous entre 12h30 et 13h30."])->withInput();
        }

        // D. Conflit de salle (Surbooking)
        if (Reservation::existeConflit($request->salle_id, $date, $debut, $fin)) {
            return back()->withErrors(['salle_id' => '🚫 Cette salle est déjà occupée sur ce créneau.'])->withInput();
        }

        try {
            $reservation = Reservation::create([
                'salle_id'         => $request->salle_id,
                'user_id'          => Auth::id() ?? 1, 
                'titre'            => strtoupper($request->nom_visiteur), // Col 1
                'date_reservation' => $date, // Col 3
                'heure_debut'      => $debut,
                'heure_fin'        => $fin,
                'description'      => $request->description,
            ]);

            // Notification Mail
            if (Auth::user() && Auth::user()->email) {
                try {
                    Mail::to(Auth::user()->email)->send(new ReservationConfirmed($reservation));
                } catch (\Exception $e) {
                    Log::warning("Échec envoi mail : " . $e->getMessage());
                }
            }

            return redirect()->route('reservations.index')
                ->with('success', "La réservation pour {$request->nom_visiteur} est confirmée.");

        } catch (\Exception $e) {
            Log::error("Erreur Store : " . $e->getMessage());
            return back()->with('error', 'Erreur technique lors de l\'enregistrement.')->withInput();
        }
    }

    /**
     * 4. Suppression (Action Col 6)
     */
    public function destroy($id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            $reservation->delete();
            
            return redirect()->route('reservations.index')
                ->with('success', 'Réservation annulée et supprimée du planning.');
        } catch (\Exception $e) {
            return back()->with('error', 'Action impossible : réservation introuvable.');
        }
    }
}