<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\{Visite, Visiteur, RendezVous, Badge, Salle, Agent, Accompagnant, Service};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Auth, Log, Storage};
use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class VisiteController extends Controller
{
    // Constantes de statut harmonisées
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_TERMINE  = 'termine'; 

    /**
     * Vérification stricte des horaires FCPB [2026-02-09]
     * Pas de rendez-vous/enregistrement entre 12h30-13h30, 16h00-08h00 et Week-ends.
     */
    private function estHorsService(): bool
    {
        $maintenant = now();
        $heure = $maintenant->format('H:i');
        
        // 1. Week-ends : personne n'est au travail [2026-02-09]
        if ($maintenant->isWeekend()) return true;

        // 2. Tranches horaires autorisées (Matin: 08:00-12:30 | Soir: 13:30-16:00)
        $estMatin = ($heure >= '08:00' && $heure < '12:30');
        $estApresMidi = ($heure >= '13:30' && $heure < '16:00');

        return !($estMatin || $estApresMidi);
    }

    public function index(Request $request): View
    {
        $query = Visite::with(['visiteur', 'user', 'agent', 'salle', 'badge', 'accompagnants']);

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Recherche multi-critères
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->whereHas('visiteur', function($sq) use ($search) {
                    $sq->where('nom', 'like', "%{$search}%")
                       ->orWhere('prenom', 'like', "%{$search}%")
                       ->orWhere('telephone', 'like', "%{$search}%");
                })
                ->orWhere('numero_badge', 'like', "%{$search}%")
                ->orWhere('code_visite', 'like', "%{$search}%");
            });
        }

        /**
         * LOGIQUE DE TRI :
         * 1. Les "en_cours" en premier.
         * 2. Les "termine" ensuite, du plus récent au plus ancien.
         */
        $visites = $query->orderByRaw("CASE WHEN statut = '" . self::STATUT_EN_COURS . "' THEN 1 ELSE 2 END ASC")
                         ->orderBy('updated_at', 'desc')
                         ->paginate(15)
                         ->withQueryString();

        return view('visites.index', [
            'visites' => $visites,
            'stats'   => $this->getStats()
        ]);
    }

    /**
     * Interface de scan pour la sortie (Mode Focus)
     */
    public function scanMode(): View
    {
        $horsService = $this->estHorsService();
        $message = $horsService ? "Le service de scan est actuellement désactivé (Hors horaires de travail)." : null;

        return view('visites.scan-focus', compact('horsService', 'message'));
    }

    public function show($id): View
    {
        $visite = Visite::with(['visiteur', 'agent', 'salle', 'badge', 'accompagnants', 'user'])->findOrFail($id);
        return view('visites.show', compact('visite'));
    }

    public function create()
    {
        // Blocage si hors service [2026-02-09]
        if ($this->estHorsService()) {
            return redirect()->route('visites.index')
                ->with('error', "Opération impossible : l'accueil est fermé (Pause 12h30-13h30, fermeture à 16h00 ou Weekend).");
        }

        $agents = Agent::with(['salle', 'service'])->orderBy('nom_complet', 'asc')->get(); 
        $services = Service::with(['agent.salle'])->orderBy('nom', 'asc')->get(); 
        $badgesDisponibles = Badge::where('statut', 'disponible')->orderBy('code_badge', 'asc')->get();
        $sallesDisponibles = Salle::all();
        
        // CORRECTION MAJEURE : date_rdv au lieu de date_rendez_vous
        $rendezVous = RendezVous::where('statut', RendezVous::STATUT_CONFIRME)
                                ->whereDate('date_rdv', Carbon::today())
                                ->get();

        return view('visites.create', compact('agents', 'services', 'badgesDisponibles', 'sallesDisponibles', 'rendezVous'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($this->estHorsService()) {
            return back()->with('error', "Enregistrement refusé : hors horaires d'ouverture.");
        }

        $validated = $request->validate([
            'visiteur_id'      => 'required|exists:visiteurs,id',
            'type_destination' => 'required|in:agent,service',
            'agent_id'         => 'required_if:type_destination,agent|nullable|exists:agents,id',
            'service_id'       => 'required_if:type_destination,service|nullable|exists:services,id',
            'salle_id'         => 'required|exists:salles,id',
            'badge_id'         => 'required|exists:badges,id',
            'motif'            => 'required|string|max:255',
            'rendez_vous_id'   => 'nullable|exists:rendez_vous,id',
            'accompagnants'    => 'nullable|array',
            'accompagnants.*.nom_complet'  => 'required_with:accompagnants|string|max:255',
            'accompagnants.*.type_piece'   => 'nullable|string',
            'accompagnants.*.numero_piece' => 'nullable|string',
            'accompagnants.*.photo_cnib'   => 'required_with:accompagnants|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        try {
            DB::beginTransaction();

            // 1. Gestion du Badge
            $badge = Badge::lockForUpdate()->findOrFail($validated['badge_id']);
            if ($badge->statut !== 'disponible') {
                throw new \Exception("Le badge #{$badge->code_badge} n'est plus disponible.");
            }
            
            // 2. Détermination du destinataire
            if ($request->type_destination === 'agent') {
                $agent = Agent::findOrFail($validated['agent_id']);
                $nomAgent = $agent->nom_complet;
                $nomService = $agent->service->nom ?? 'Direction';
                $finalAgentId = $agent->id;
            } else {
                $service = Service::with('agent')->findOrFail($validated['service_id']);
                $nomAgent = $service->agent ? $service->agent->nom_complet : "Responsable " . $service->nom;
                $nomService = $service->nom;
                $finalAgentId = $service->agent_id ?? null;
            }

            // 3. Vérification de la salle
            $salle = Salle::lockForUpdate()->findOrFail($validated['salle_id']);
            if ($salle->places_occupees >= $salle->capacite) {
                return back()->withInput()->with('error', "La salle {$salle->nom} est pleine.");
            }

            // 4. Création de la Visite
            $visite = Visite::create([
                'visiteur_id'    => $validated['visiteur_id'],
                'agent_id'       => $finalAgentId,
                'agent_visite'   => $nomAgent, 
                'service_visite' => $nomService, 
                'salle_id'       => $salle->id,
                'user_id'        => Auth::id(),
                'motif'          => $validated['motif'],
                'badge_id'       => $badge->id,
                'numero_badge'   => $badge->code_badge,
                'statut'         => self::STATUT_EN_COURS,
                'heure_entree'   => now(),
                'rendez_vous_id' => $validated['rendez_vous_id'] ?? null,
                'code_visite'    => 'VST-' . strtoupper(bin2hex(random_bytes(3)))
            ]);

            // 5. Gestion des Accompagnants
            if ($request->has('accompagnants')) {
                foreach ($request->accompagnants as $data) {
                    if (isset($data['photo_cnib'])) {
                        $photoPath = $data['photo_cnib']->store('delegations', 'public');
                        
                        Accompagnant::create([
                            'visite_id'    => $visite->id,
                            'nom_complet'  => $data['nom_complet'],
                            'type_piece'   => $data['type_piece'] ?? 'CNIB',
                            'numero_piece' => $data['numero_piece'] ?? 'N/A',
                            'photo_cnib'   => $photoPath
                        ]);
                    }
                }
            }

            // 6. Mise à jour des statuts
            $badge->update(['statut' => 'occupe']);
            $salle->increment('places_occupees');

            if (!empty($validated['rendez_vous_id'])) {
                RendezVous::where('id', $validated['rendez_vous_id'])->update(['statut' => self::STATUT_TERMINE]);
            }

            DB::commit();
            return redirect()->route('visites.index')->with('success', "La visite a été enregistrée avec succès.");
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Store Visite Error: " . $e->getMessage());
            return back()->withInput()->with('error', "Erreur : " . $e->getMessage());
        }
    }

    public function destroy($id): RedirectResponse
    {
        try {
            DB::transaction(function () use ($id) {
                $visite = Visite::with('accompagnants')->findOrFail($id);

                if ($visite->statut === self::STATUT_EN_COURS) {
                    Badge::where('id', $visite->badge_id)->update(['statut' => 'disponible']);
                    if ($visite->salle_id) {
                        Salle::where('id', $visite->salle_id)->decrement('places_occupees');
                    }
                }

                foreach ($visite->accompagnants as $acc) {
                    if ($acc->photo_cnib) {
                        Storage::disk('public')->delete($acc->photo_cnib);
                    }
                }

                $visite->delete();
            });

            return redirect()->route('visites.index')->with('success', "L'enregistrement a été supprimé avec succès.");
        } catch (\Exception $e) {
            return back()->with('error', "Impossible de supprimer : " . $e->getMessage());
        }
    }

    public function cloturerVisiteManuelle($id): RedirectResponse
    {
        $visite = Visite::findOrFail($id);
        return $this->cloturerVisite($visite);
    }

    public function processScan(Request $request): RedirectResponse
    {
        $request->validate(['code_visite' => 'required|string']);
        $code = trim($request->code_visite);

        $visite = Visite::where('statut', self::STATUT_EN_COURS)
                        ->where(function($q) use ($code) {
                            $q->where('code_visite', $code)->orWhere('numero_badge', $code);
                        })->first();

        if (!$visite) {
            return back()->with('error', "Visite non trouvée ou déjà terminée.");
        }

        return $this->cloturerVisite($visite);
    }

    private function cloturerVisite(Visite $visite): RedirectResponse
    {
        try {
            DB::transaction(function () use ($visite) {
                $visite->update([
                    'heure_sortie' => now(), 
                    'statut' => self::STATUT_TERMINE
                ]);

                Badge::where('id', $visite->badge_id)->update(['statut' => 'disponible']);

                if ($visite->salle_id) {
                    $salle = Salle::lockForUpdate()->find($visite->salle_id);
                    if ($salle && $salle->places_occupees > 0) {
                        $salle->decrement('places_occupees');
                    }
                }
            });
            return redirect()->route('visites.index')->with('success', "Sortie validée avec succès.");
        } catch (\Exception $e) {
            Log::error("Clôture Visite Error: " . $e->getMessage());
            return back()->with('error', "Erreur technique lors de la clôture.");
        }
    }

    private function getStats(): array
    {
        return [
            'visites_jour' => Visite::whereDate('heure_entree', Carbon::today())->count(),
            'en_cours'     => Visite::where('statut', self::STATUT_EN_COURS)->count(),
            'terminees'    => Visite::where('statut', self::STATUT_TERMINE)->count(),
        ];
    }
}