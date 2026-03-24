<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\{Visite, Visiteur, RendezVous, Badge, Salle, Agent, Accompagnant, Service};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Auth, Log, Storage};
use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;

class VisiteController extends Controller
{
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_TERMINE  = 'termine'; 

    /**
     * Affiche les détails d'une visite (Correction Erreur 500)
     */
    public function show($id): View
    {
        $visite = Visite::with(['visiteur', 'accompagnants', 'agent.service', 'salle', 'badge'])
                        ->findOrFail($id);

        // Préparation du QR Code pour le badge (base64 pour inclusion directe dans le SVG/HTML)
        $qrCodeBase64 = base64_encode($visite->code_visite); 

        return view('visites.show', compact('visite', 'qrCodeBase64'));
    }

    /**
     * Mode scan pour une sortie rapide
     */
    public function scanMode(): View
    {
        return view('visites.scan-focus');
    }

    /**
     * Vérification des horaires FCPB (08h-12h30 / 13h30-16h)
     */
    private function estHorsService(): bool
    {
        $maintenant = now();
        if ($maintenant->isWeekend()) return true;

        $heure = $maintenant->format('H:i');
        $estMatin = ($heure >= '08:00' && $heure < '12:30');
        $estApresMidi = ($heure >= '13:30' && $heure < '16:00');

        return !($estMatin || $estApresMidi);
    }

    public function index(Request $request): View
    {
        $query = Visite::with(['visiteur', 'user', 'agent', 'salle', 'badge', 'accompagnants']);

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

    public function create()
    {
        if ($this->estHorsService()) {
            return redirect()->route('visites.index')
                ->with('error', "L'accueil est actuellement fermé (Horaires FCPB).");
        }

        $agents = Agent::with(['salle', 'service'])->orderBy('nom_complet', 'asc')->get(); 
        $services = Service::with(['agent.salle'])->orderBy('nom', 'asc')->get(); 
        $badgesDisponibles = Badge::where('statut', 'disponible')->orderBy('code_badge', 'asc')->get();
        $sallesDisponibles = Salle::all(); 
        
        $rendezVous = RendezVous::where('statut', 'confirme')
                                ->whereDate('date_rdv', Carbon::today())
                                ->get();

        return view('visites.create', compact('agents', 'services', 'badgesDisponibles', 'sallesDisponibles', 'rendezVous'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($this->estHorsService()) {
            return back()->with('error', "Action refusée : Hors horaires de service.");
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
            'accompagnants.*.nom_complet' => 'required_with:accompagnants|string|max:255',
            'accompagnants.*.photo_cnib'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // 1. Verrouiller le Badge et la Salle
                $badge = Badge::lockForUpdate()->findOrFail($validated['badge_id']);
                if ($badge->statut !== 'disponible') {
                    throw new \Exception("Le badge #{$badge->code_badge} vient d'être pris.");
                }

                $salle = Salle::lockForUpdate()->findOrFail($validated['salle_id']);
                $nbPersonnes = 1 + ($request->has('accompagnants') ? count($request->accompagnants) : 0);

                if (($salle->places_occupees + $nbPersonnes) > $salle->capacite) {
                    throw new \Exception("Capacité insuffisante pour la salle {$salle->nom}.");
                }

                // 2. Destination
                if ($request->type_destination === 'agent') {
                    $agent = Agent::findOrFail($validated['agent_id']);
                    $nomAgent = $agent->nom_complet;
                    $nomService = $agent->service->nom ?? 'Standard';
                    $finalAgentId = $agent->id;
                } else {
                    $service = Service::with('agent')->findOrFail($validated['service_id']);
                    $nomAgent = $service->agent ? $service->agent->nom_complet : "Responsable " . $service->nom;
                    $nomService = $service->nom;
                    $finalAgentId = $service->agent_id; 
                }

                // 3. Création Visite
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
                    'code_visite'    => 'VST-' . strtoupper(substr(md5(uniqid()), 0, 6))
                ]);

                // 4. Accompagnants avec upload réel
                if ($request->has('accompagnants')) {
                    foreach ($request->file('accompagnants', []) as $key => $fileData) {
                        $path = null;
                        if (isset($fileData['photo_cnib']) && $fileData['photo_cnib'] instanceof UploadedFile) {
                            $path = $fileData['photo_cnib']->store('delegations', 'public');
                        }

                        Accompagnant::create([
                            'visite_id'    => $visite->id,
                            'nom_complet'  => $request->accompagnants[$key]['nom_complet'],
                            'type_piece'   => $request->accompagnants[$key]['type_piece'] ?? 'CNIB',
                            'numero_piece' => $request->accompagnants[$key]['numero_piece'] ?? 'N/A',
                            'photo_cnib'   => $path
                        ]);
                    }
                }

                // 5. Maj Statuts
                $badge->update(['statut' => 'occupe']);
                $salle->increment('places_occupees', $nbPersonnes);

                if (!empty($validated['rendez_vous_id'])) {
                    RendezVous::where('id', $validated['rendez_vous_id'])->update(['statut' => 'termine']);
                }

                return redirect()->route('visites.index')->with('success', "Visite enregistrée.");
            });
            
        } catch (\Exception $e) {
            Log::error("Erreur Store Visite: " . $e->getMessage());
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function processScan(Request $request): RedirectResponse
    {
        $request->validate(['code_visite' => 'required|string']);
        $code = trim($request->code_visite);

        $visite = Visite::where('statut', self::STATUT_EN_COURS)
                        ->where(function($q) use ($code) {
                            $q->where('code_visite', $code)
                              ->orWhere('numero_badge', $code);
                        })->first();

        if (!$visite) {
            return back()->with('error', "Aucune visite active trouvée.");
        }

        return $this->cloturerVisite($visite);
    }

    public function cloturerVisiteManuelle($id): RedirectResponse
    {
        $visite = Visite::findOrFail($id);
        return $this->cloturerVisite($visite);
    }

    private function cloturerVisite(Visite $visite): RedirectResponse
    {
        try {
            DB::transaction(function () use ($visite) {
                if ($visite->statut === self::STATUT_TERMINE) return;

                $nbPersonnes = 1 + $visite->accompagnants()->count();

                $visite->update([
                    'heure_sortie' => now(), 
                    'statut' => self::STATUT_TERMINE
                ]);

                Badge::where('id', $visite->badge_id)->update(['statut' => 'disponible']);

                if ($visite->salle_id) {
                    $salle = Salle::lockForUpdate()->find($visite->salle_id);
                    if ($salle) {
                        $salle->decrement('places_occupees', min($salle->places_occupees, $nbPersonnes));
                    }
                }
            });

            return redirect()->route('visites.show', $visite->id)
                ->with('success', "Sortie enregistrée avec succès.");

        } catch (\Exception $e) {
            Log::error("Erreur Clôture: " . $e->getMessage());
            return back()->with('error', "Erreur technique lors de la clôture.");
        }
    }

    public function destroy($id): RedirectResponse
    {
        try {
            DB::transaction(function () use ($id) {
                $visite = Visite::with('accompagnants')->findOrFail($id);

                if ($visite->statut === self::STATUT_EN_COURS) {
                    $nbPersonnes = 1 + $visite->accompagnants->count();
                    Badge::where('id', $visite->badge_id)->update(['statut' => 'disponible']);
                    if ($visite->salle_id) {
                        $salle = Salle::find($visite->salle_id);
                        if($salle) $salle->decrement('places_occupees', min($salle->places_occupees, $nbPersonnes));
                    }
                }

                foreach ($visite->accompagnants as $acc) {
                    if ($acc->photo_cnib) Storage::disk('public')->delete($acc->photo_cnib);
                }

                $visite->delete();
            });

            return redirect()->route('visites.index')->with('success', "Visite supprimée.");
        } catch (\Exception $e) {
            return back()->with('error', "Erreur suppression : " . $e->getMessage());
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