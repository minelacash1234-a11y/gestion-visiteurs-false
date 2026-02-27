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
     * 1. Liste des réservations
     */
    public function index()
    {
        $reservations = Reservation::with(['salle', 'user'])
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
        $salles = Salle::whereNotIn('statut', ['Maintenance', 'Sécurité'])->get();

        if ($salles->isEmpty()) {
            return redirect()->route('salles.index')
                ->with('error', 'Aucune salle disponible pour le moment.');
        }

        return view('reservations.create', compact('salles'));
    }

    /**
     * 3. Enregistrement (Zéro contrainte horaire)
     */
    public function store(Request $request)
    {
        $request->validate([
            'salle_id'         => 'required|exists:salles,id',
            'nom_visiteur'     => 'required|string|max:255', 
            'date_reservation' => 'required|date', 
            'heure_debut'      => 'required|date_format:H:i',
            'heure_fin'        => 'required|date_format:H:i|after:heure_debut',
            'description'      => 'nullable|string|max:500',
        ]);

        // Vérification unique : Conflit d'occupation
        if (Reservation::existeConflit($request->salle_id, $request->date_reservation, $request->heure_debut, $request->heure_fin)) {
            return back()->withErrors(['salle_id' => '🚫 Cette salle est déjà occupée sur ce créneau.'])->withInput();
        }

        try {
            $reservation = Reservation::create([
                'salle_id'         => $request->salle_id,
                'user_id'          => Auth::id() ?? 1, 
                'titre'            => strtoupper($request->nom_visiteur),
                'date_reservation' => $request->date_reservation,
                'heure_debut'      => $request->heure_debut,
                'heure_fin'        => $request->heure_fin,
                'description'      => $request->description,
            ]);

            if (Auth::user() && Auth::user()->email) {
                try { Mail::to(Auth::user()->email)->send(new ReservationConfirmed($reservation)); } 
                catch (\Exception $e) { Log::warning("Mail non envoyé: " . $e->getMessage()); }
            }

            return redirect()->route('reservations.index')->with('success', "Réservation enregistrée avec succès.");

        } catch (\Exception $e) {
            Log::error("Erreur Store Reservation : " . $e->getMessage());
            return back()->with('error', 'Erreur technique lors de l\'enregistrement.')->withInput();
        }
    }

    /**
     * 4. Affichage des détails (Voir)
     */
    public function show(Reservation $reservation)
    {
        return view('reservations.show', compact('reservation'));
    }

    /**
     * 5. Formulaire de modification (Editer)
     */
    public function edit(Reservation $reservation)
    {
        $salles = Salle::whereNotIn('statut', ['Maintenance', 'Sécurité'])->get();
        return view('reservations.edit', compact('reservation', 'salles'));
    }

    /**
     * 6. Mise à jour (Update)
     */
    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'salle_id'         => 'required|exists:salles,id',
            'nom_visiteur'     => 'required|string|max:255',
            'date_reservation' => 'required|date',
            'heure_debut'      => 'required|date_format:H:i',
            'heure_fin'        => 'required|date_format:H:i|after:heure_debut',
            'description'      => 'nullable|string|max:500',
        ]);

        // Vérification de conflit en excluant la réservation actuelle
        $conflit = Reservation::where('salle_id', $request->salle_id)
            ->where('date_reservation', $request->date_reservation)
            ->where('id', '!=', $reservation->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('heure_debut', [$request->heure_debut, $request->heure_fin])
                      ->orWhereBetween('heure_fin', [$request->heure_debut, $request->heure_fin]);
            })->exists();

        if ($conflit) {
            return back()->withErrors(['salle_id' => '🚫 Créneau indisponible pour cette salle.'])->withInput();
        }

        $reservation->update([
            'salle_id'         => $request->salle_id,
            'titre'            => strtoupper($request->nom_visiteur),
            'date_reservation' => $request->date_reservation,
            'heure_debut'      => $request->heure_debut,
            'heure_fin'        => $request->heure_fin,
            'description'      => $request->description,
        ]);

        return redirect()->route('reservations.index')->with('success', 'Réservation modifiée avec succès.');
    }

    /**
     * 7. Suppression
     */
    public function destroy($id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            $reservation->delete();
            return redirect()->route('reservations.index')->with('success', 'Réservation supprimée.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }
}