<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\{Visite, Visiteur, RendezVous, Badge, Salle, Agent, Accompagnant, Service};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Auth, Log, Storage};
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class VisiteController extends Controller
{
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_TERMINE = 'termine'; 

    /**
     * Vérification stricte des horaires FCPB [cite: 2026-02-09]
     * Interdiction : 12h30-13h30, après 16h00, et week-ends.
     */
    private function estHorsService()
    {
        $maintenant = now();
        $heure = $maintenant->format('H:i');
        
        // Personne n'est au travail les samedis et dimanches [cite: 2026-02-09]
        if ($maintenant->isWeekend()) return true;

        // Horaires autorisés : 08h00-12h30 et 13h30-16h00 [cite: 2026-02-09]
        $matin = ($heure >= '08:00' && $heure < '12:30');
        $apresMidi = ($heure >= '13:30' && $heure < '16:00');

        return !($matin || $apresMidi);
    }

    public function index(Request $request)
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

        return view('visites.index', [
            'visites' => $query->latest('heure_entree')->paginate(15)->withQueryString(),
            'stats'   => $this->getStats()
        ]);
    }

    public function create()
    {
        // Blocage si hors horaires [cite: 2026-02-09]
        if ($this->estHorsService()) {
            return redirect()->route('visites.index')
                ->with('error', "Opération impossible : pause (12h30-13h30), fermeture (16h00) ou week-end.");
        }

        // Récupération des agents avec leur salle pour l'attribution auto
        $agents = Agent::with('salle')->orderBy('nom_complet', 'asc')->get(); 
        
        // CORRECTION CRUCIALE : Eager loading de 'salle' pour charger le bureau (ex: Yonli Alida) [cite: 2026-02-18]
        $services = Service::with('salle')->orderBy('nom', 'asc')->get(); 
        
        $badgesDisponibles = Badge::where('statut', 'disponible')->get();
        $sallesDisponibles = Salle::all();

        $rendezVous = RendezVous::where('statut', 'confirme')
                                ->whereDate('date_rendez_vous', Carbon::today())
                                ->get();

        return view('visites.create', compact('agents', 'services', 'badgesDisponibles', 'sallesDisponibles', 'rendezVous'));
    }

    public function store(Request $request)
    {
        if ($this->estHorsService()) {
            return back()->with('error', "Enregistrement impossible hors horaires de service [cite: 2026-02-09].");
        }

        $validated = $request->validate([
            'visiteur_id'      => 'required|exists:visiteurs,id',
            'type_destination' => 'required|in:agent,service',
            'agent_id'         => 'required_if:type_destination,agent|nullable|exists:agents,id',
            'service_id'       => 'required_if:type_destination,service|nullable|exists:services,id',
            'salle_id'         => 'required|exists:salles,id', // Transmis par le champ caché auto-rempli
            'numero_badge'     => 'required|exists:badges,code', 
            'motif'            => 'required|string|max:255',
            'rendez_vous_id'   => 'nullable|exists:rendez_vous,id',
            'accompagnants'    => 'nullable|array',
            'accompagnants.*.nom_complet' => 'required_with:accompagnants|string|max:255',
            'accompagnants.*.photo_cnib'  => 'required_with:accompagnants|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $salle = Salle::findOrFail($validated['salle_id']);
        if ($salle->places_occupees >= $salle->capacite) {
            return back()->withInput()->with('error', "Le bureau {$salle->nom} est complet.");
        }

        if (Visite::where('visiteur_id', $validated['visiteur_id'])->where('statut', self::STATUT_EN_COURS)->exists()) {
            return back()->withInput()->with('error', "Ce visiteur est déjà présent.");
        }

        try {
            DB::beginTransaction();

            $badge = Badge::where('code', $validated['numero_badge'])->lockForUpdate()->firstOrFail();
            
            // Détermination dynamique des noms pour l'historique
            if ($request->type_destination === 'agent') {
                $agent = Agent::findOrFail($validated['agent_id']);
                $nomAgent = $agent->nom_complet;
                $nomService = $agent->service->nom ?? $agent->fonction;
            } else {
                $service = Service::findOrFail($validated['service_id']);
                $nomAgent = $service->chef_service_nom ?? "Responsable Service";
                $nomService = $service->nom;
            }
            
            $visite = Visite::create([
                'visiteur_id'    => $validated['visiteur_id'],
                'agent_id'       => $validated['agent_id'] ?? null,
                'agent_visite'   => $nomAgent, 
                'service_visite' => $nomService, 
                'salle_id'       => $validated['salle_id'], // Bureau attribué automatiquement (ex: Yonli Alida)
                'user_id'        => Auth::id(),
                'motif'          => $validated['motif'],
                'badge_id'       => $badge->id,
                'numero_badge'   => $badge->code,
                'statut'         => self::STATUT_EN_COURS,
                'heure_entree'   => now(),
                'rendez_vous_id' => $validated['rendez_vous_id'] ?? null,
            ]);

            // Gestion des accompagnants (Numérotation à partir de 1 en JS) [cite: 2026-01-31]
            if ($request->has('accompagnants')) {
                foreach ($request->accompagnants as $data) {
                    $photoPath = $data['photo_cnib']->store('cnib_delegations', 'public');
                    Accompagnant::create([
                        'visite_id'   => $visite->id,
                        'nom_complet' => $data['nom_complet'],
                        'type_piece'  => $data['type_piece'] ?? 'CNIB',
                        'numero_piece'=> $data['numero_piece'] ?? null,
                        'photo_cnib'  => $photoPath
                    ]);
                }
            }

            $badge->update(['statut' => 'occupe']);
            $salle->increment('places_occupees');

            if (!empty($validated['rendez_vous_id'])) {
                RendezVous::where('id', $validated['rendez_vous_id'])->update(['statut' => 'termine']);
            }

            DB::commit();
            return redirect()->route('visites.index')->with('success', "Visite enregistrée. Localisation : {$salle->nom}.");
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur Store Visite: " . $e->getMessage());
            return back()->withInput()->with('error', "Erreur système : Impossible d'enregistrer la visite.");
        }
    }

    public function show($id)
    {
        $visite = Visite::with(['visiteur', 'user', 'agent', 'salle', 'badge', 'accompagnants'])->findOrFail($id);
        $qrCodeData = QrCode::format('svg')->size(150)->generate($visite->code_visite);
        $qrCodeBase64 = base64_encode($qrCodeData);

        return view('visites.show', compact('visite', 'qrCodeBase64'));
    }

    public function processScan(Request $request)
    {
        $request->validate(['code_visite' => 'required|string']);
        $code = trim($request->code_visite);

        $visite = Visite::where('statut', self::STATUT_EN_COURS)
                        ->where(function($q) use ($code) {
                            $q->where('code_visite', $code)
                              ->orWhere('numero_badge', $code);
                        })->first();

        if (!$visite) {
            return back()->with('error', "Code invalide ou visiteur déjà sorti.");
        }

        return $this->cloturerVisite($visite);
    }

    private function cloturerVisite(Visite $visite)
    {
        try {
            DB::transaction(function () use ($visite) {
                $visite->update([
                    'heure_sortie' => now(),
                    'statut'       => self::STATUT_TERMINE 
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
            Log::error("Erreur Clôture: " . $e->getMessage());
            return back()->with('error', "Erreur technique lors de la clôture.");
        }
    }

    private function getStats()
    {
        // Numérotation commençant à 1 [cite: 2026-01-31]
        return [
            '1. Visites du jour' => Visite::whereDate('heure_entree', Carbon::today())->count(),
            '2. Présents'         => Visite::where('statut', self::STATUT_EN_COURS)->count(),
            '3. Terminé(e)s'      => Visite::where('statut', self::STATUT_TERMINE)->count(),
        ];
    }
}