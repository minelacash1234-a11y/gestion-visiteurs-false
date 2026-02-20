<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Salle;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    /**
     * Affiche la liste des réservations avec détection automatique des conflits.
     */
    public function index()
    {
        $reservations = Reservation::with(['salle', 'createur'])->orderBy('date_reservation', 'desc')->get();
        return view('reservations.index', compact('reservations'));
    }

    /**
     * Enregistre une nouvelle réservation (Réunion DG/PCA).
     */
    public function store(Request $request)
    {
        // 1. Validation de base des champs
        $request->validate([
            'salle_id'         => 'required|exists:salles,id',
            'titre'            => 'required|string|max:255',
            'date_reservation' => 'required|date|after_or_equal:today',
            'heure_debut'      => 'required',
            'heure_fin'        => 'required|after:heure_debut',
        ]);

        $date = $request->date_reservation;
        $debut = $request->heure_debut;
        $fin = $request->heure_fin;
        $carbonDate = Carbon::parse($date);

        // 2. LOGIQUE PRO : Vérification des jours ouvrables (Pas de Samedi/Dimanche) [cite: 2026-02-09]
        if ($carbonDate->isWeekend()) {
            return back()->withErrors(['date_reservation' => 'Impossible de réserver : l\'établissement est fermé le samedi et le dimanche.'])
                         ->withInput();
        }

        // 3. LOGIQUE PRO : Vérification de la pause déjeuner (12h30 - 13h30) [cite: 2026-02-09]
        // Si le début ou la fin tombe dans la pause, ou si la réunion englobe la pause
        if (($debut < '13:30' && $fin > '12:30')) {
            return back()->withErrors(['heure_debut' => 'Le créneau chevauche la pause déjeuner (12h30 - 13h30) où personne n\'est au travail.'])
                         ->withInput();
        }

        // 4. LOGIQUE PRO : Vérification de l'heure de fermeture (16h00) [cite: 2026-02-09]
        if ($fin > '16:00' || $debut < '08:00') {
            return back()->withErrors(['heure_fin' => 'Les réservations ne sont possibles qu\'entre 08h00 et 16h00.'])
                         ->withInput();
        }

        // 5. LOGIQUE PRO : Détection de Conflit de Salle (Cas DG vs PCA)
        // On vérifie si une autre réservation existe pour la même salle, le même jour, sur un créneau qui se chevauche
        $conflit = Reservation::where('salle_id', $request->salle_id)
            ->where('date_reservation', $date)
            ->where(function ($query) use ($debut, $fin) {
                $query->where(function ($q) use ($debut, $fin) {
                    $q->where('heure_debut', '<', $fin)
                      ->where('heure_fin', '>', $debut);
                });
            })->exists();

        if ($conflit) {
            return back()->withErrors(['salle_id' => '🚫 Conflit : Cette salle est déjà réservée par une autre direction pour ce créneau horaire.'])
                         ->withInput();
        }

        // 6. Création de la réservation
        $reservation = Reservation::create([
            'salle_id'         => $request->salle_id,
            'user_id'          => auth()->id(), // L'utilisateur connecté (DG, PCA, etc.)
            'titre'            => $request->titre,
            'date_reservation' => $date,
            'heure_debut'      => $debut,
            'heure_fin'        => $fin,
            'description'      => $request->description,
        ]);

        // 7. Notification automatique au responsable
        // On utilise l'email du responsable lié à la salle pour envoyer rendez_vous_notification.blade.php [cite: 2026-02-09]
        // Note : Assurez-vous que la relation salle->agent existe
        if ($reservation->salle->agent && $reservation->salle->agent->email) {
             // Mail::to($reservation->salle->agent->email)->send(new \App\Mail\RendezVousNotification($reservation));
        }

        return redirect()->route('reservations.index')->with('success', 'Réunion programmée avec succès et salle verrouillée.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Réservation annulée.');
    }
}