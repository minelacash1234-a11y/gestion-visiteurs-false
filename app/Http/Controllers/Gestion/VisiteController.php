<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\{Visite, Visiteur, RendezVous, Badge, Salle, Agent, Service, Setting};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Auth, Log};
use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class VisiteController extends Controller
{
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_TERMINE  = 'termine';

    /**
     * Affiche la liste des visites avec statistiques
     */
    public function index(Request $request): View
    {
        $query = Visite::with(['visiteur', 'agent', 'salle', 'badge']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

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
     * AJOUTÉ : Méthode pour le mode Scan / Sortie
     * Note : On utilise 'scan-focus' comme demandé précédemment
     */
    public function scanMode(): View
    {
        return view('visites.scan-focus');
    }

    /**
     * Formulaire de création d'une visite
     */
    public function create()
    {
        if ($this->estHorsService()) {
            return redirect()->route('visites.index')->with('error', "L'accueil est actuellement fermé (hors horaires ou pause).");
        }

        // Utilisation de 'name' car c'est le nom actuel de la colonne en base de données
        $agents = Agent::where('statut', 'Actif')->with(['salle', 'service'])->orderBy('name', 'asc')->get();
        $services = Service::with(['agent.salle'])->orderBy('nom', 'asc')->get();
        $badgesDisponibles = Badge::where('statut', 'disponible')->orderBy('code_badge', 'asc')->get();
        $sallesDisponibles = Salle::withCount('agents')->get();      
        $rendezVous = RendezVous::where('statut', 'confirme')
                                ->whereDate('date_rdv', Carbon::today())
                                ->get();

        return view('visites.create', compact('agents', 'services', 'badgesDisponibles', 'sallesDisponibles', 'rendezVous'));
    }

    /**
     * Détails d'une visite
     */
    public function show($id): View
    {
        $visite = Visite::with(['visiteur', 'agent', 'salle', 'badge', 'accompagnants'])->findOrFail($id);
        return view('visites.show', compact('visite'));
    }

    /**
     * Enregistrement d'une nouvelle visite
     */
    public function store(Request $request): RedirectResponse
    {
        if ($this->estHorsService()) {
            return back()->with('error', "Action refusée : Le personnel est actuellement indisponible.");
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
        ]);

        try {
            DB::transaction(function () use ($request, $validated) {
                // 1. Verrouillage du Badge
                $badge = Badge::lockForUpdate()->findOrFail($validated['badge_id']);
                if ($badge->statut !== 'disponible') {
                    throw new \Exception("Le badge sélectionné vient d'être attribué.");
                }

                // 2. Vérification de la Capacité de la salle
                $salle = Salle::withCount('agents')->lockForUpdate()->findOrFail($validated['salle_id']);
                $visitesActuelles = Visite::where('salle_id', $salle->id)
                                          ->where('statut', self::STATUT_EN_COURS)
                                          ->count();

                if ($salle->agents_count > 0 && $visitesActuelles >= $salle->agents_count) {
                    throw new \Exception("Le bureau {$salle->nom} est complet.");
                }

                // 3. Identification de l'agent (on utilise 'name')
                if ($request->type_destination === 'agent') {
                    $agent = Agent::findOrFail($validated['agent_id']);
                    $nomAgent = $agent->name;
                    $nomService = $agent->service->nom ?? 'DIRECTION';
                    $finalAgentId = $agent->id;
                } else {
                    $service = Service::with('agent')->findOrFail($validated['service_id']);
                    $finalAgentId = $service->agent_id;
                    $nomAgent = $service->agent ? $service->agent->name : "RESPONSABLE " . $service->nom;
                    $nomService = $service->nom;
                }

                // 4. Création de la visite
                Visite::create([
                    'visiteur_id'    => $validated['visiteur_id'],
                    'agent_id'       => $finalAgentId,
                    'agent_visite'   => $nomAgent,
                    'service_visite' => $nomService,
                    'salle_id'       => $salle->id,
                    'motif'          => $validated['motif'],
                    'badge_id'       => $badge->id,
                    'numero_badge'   => $badge->code_badge,
                    'statut'         => self::STATUT_EN_COURS,
                    'heure_entree'   => now(),
                    'user_id'        => Auth::id(),
                    'rendez_vous_id' => $validated['rendez_vous_id'] ?? null,
                ]);

                // 5. Mises à jour des statuts (is_occupied)
                $badge->update(['statut' => 'occupe']);
                
                if ($finalAgentId) {
                    Agent::where('id', $finalAgentId)->update(['is_occupied' => true]);
                }

                if (!empty($validated['rendez_vous_id'])) {
                    RendezVous::where('id', $validated['rendez_vous_id'])->update(['statut' => 'termine']);
                }
            });

            return redirect()->route('visites.index')->with('success', "Visite enregistrée avec succès.");

        } catch (\Exception $e) {
            Log::error("Erreur Store Visite: " . $e->getMessage());
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Clôture d'une visite (Sortie)
     */
    public function cloturerVisiteManuelle($id): RedirectResponse
    {
        $visite = Visite::findOrFail($id);
        
        try {
            DB::transaction(function () use ($visite) {
                if ($visite->statut === self::STATUT_TERMINE) return;
                
                $visite->update([
                    'heure_sortie' => now(), 
                    'statut' => self::STATUT_TERMINE
                ]);

                // Libération de l'agent (is_occupied)
                if ($visite->agent_id) {
                    Agent::where('id', $visite->agent_id)->update(['is_occupied' => false]);
                }

                // Libération du badge
                if ($visite->badge_id) {
                    Badge::where('id', $visite->badge_id)->update(['statut' => 'disponible']);
                }
            });

            return redirect()->route('visites.index')->with('success', "Sortie enregistrée avec succès.");
        } catch (\Exception $e) {
            Log::error("Erreur Clôture: " . $e->getMessage());
            return back()->with('error', "Erreur technique lors de la clôture.");
        }
    }

    /**
     * Vérifie si l'établissement est fermé (Horaires paramétrables)
     */
    private function estHorsService(): bool
    {
        $maintenant = now();
        $settings = Setting::whereIn('key', ['start_hour', 'end_hour', 'pause_start', 'pause_end', 'block_weekend'])
                           ->pluck('value', 'key');

        // Blocage week-end
        if (($settings['block_weekend'] ?? '0') == '1' && $maintenant->isWeekend()) return true;

        $heureActuelle = $maintenant->format('H:i');

        // Pause déjeuner (12:30 - 13:30)
        if ($heureActuelle >= ($settings['pause_start'] ?? '12:30') && $heureActuelle < ($settings['pause_end'] ?? '13:30')) return true;

        // Hors horaires de travail (08:00 - 16:00)
        if ($heureActuelle < ($settings['start_hour'] ?? '08:00') || $heureActuelle >= ($settings['end_hour'] ?? '16:00')) return true;

        return false;
    }

    /**
     * Statistiques pour le tableau de bord
     */
    private function getStats(): array
    {
        return [
            'visites_jour' => Visite::whereDate('heure_entree', Carbon::today())->count(),
            'en_cours'     => Visite::where('statut', self::STATUT_EN_COURS)->count(),
            'terminees'    => Visite::where('statut', self::STATUT_TERMINE)->count(),
        ];
    }
}