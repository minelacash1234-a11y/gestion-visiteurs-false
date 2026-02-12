<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Visiteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Storage, DB, Log};
use Illuminate\Support\Str;
use Carbon\Carbon;

class VisiteurController extends Controller
{
    /**
     * 1. RECHERCHE AJAX (Optimisée pour TomSelect)
     */
    public function search(Request $request)
    {
        $term = $request->query('q');

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $visiteurs = Visiteur::where(function($query) use ($term) {
                $query->where('nom', 'like', "%{$term}%")
                      ->orWhere('prenom', 'like', "%{$term}%")
                      ->orWhere('entreprise', 'like', "%{$term}%")
                      ->orWhere('telephone', 'like', "%{$term}%");
            })
            ->where('statut', 'actif') 
            ->limit(15)
            ->get();

        $results = $visiteurs->map(function ($v) {
            return [
                'id'           => $v->id,
                'nom'          => Str::upper($v->nom),
                'prenom'       => $v->prenom,
                'entreprise'   => $v->entreprise ?? 'Individuel',
                'display_name' => Str::upper($v->nom) . " " . $v->prenom . " (" . ($v->entreprise ?? 'Individuel') . ")"
            ];
        });

        return response()->json($results);
    }

    /**
     * 2. LISTE & STATISTIQUES
     */
    public function index(Request $request)
    {
        $query = Visiteur::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('numero_piece', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', Str::lower($request->type));
        }

        $visiteurs = $query->orderBy('id', 'desc')->paginate(10);
        
        $stats = [
            'total'       => Visiteur::count(),
            'aujourdhui'  => Visiteur::whereDate('created_at', Carbon::today())->count(),
            'entreprises' => Visiteur::whereNotNull('entreprise')
                                    ->where('entreprise', '!=', '')
                                    ->distinct()
                                    ->count('entreprise')
        ];

        return view('visiteurs.index', compact('visiteurs', 'stats'));
    }

    /**
     * 3. FORMULAIRES (Création, Édition, Détails)
     */
    public function create()
    {
        return view('visiteurs.create');
    }

    public function show(Visiteur $visiteur)
    {
        return view('visiteurs.show', compact('visiteur'));
    }

    public function edit(Visiteur $visiteur)
    {
        return view('visiteurs.edit', compact('visiteur'));
    }

    /**
     * 4. ENREGISTREMENT
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'              => 'required|string|max:255',
            'prenom'           => 'required|string|max:255',
            'sexe'             => 'required|string|in:M,F,A',
            'type_piece'       => 'required|string',
            'numero_piece'     => 'required|string|unique:visiteurs,numero_piece',
            'telephone'        => 'required|string|unique:visiteurs,telephone',
            'email'            => 'nullable|email|unique:visiteurs,email',
            'type'             => 'required|string',
            'photo_base64'     => 'nullable|string',
            'signature_base64' => 'nullable|string',
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'unique'   => 'Cette information est déjà enregistrée.',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->except(['photo_base64', 'signature_base64']);
            $data['nom']    = Str::upper($request->nom);
            $data['prenom'] = Str::title($request->prenom);
            $data['statut'] = 'actif';
            $data['type']   = Str::lower($request->type);

            if ($request->filled('photo_base64')) {
                $data['photo'] = $this->storeBase64($request->photo_base64, 'visiteurs');
            }

            if ($request->filled('signature_base64')) {
                $data['signature'] = $this->storeBase64($request->signature_base64, 'signatures');
            }

            Visiteur::create($data);

            DB::commit();
            return redirect()->route('visiteurs.index')->with('success', 'Visiteur enregistré avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Store Visiteur Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    /**
     * 5. MISE À JOUR
     */
    public function update(Request $request, Visiteur $visiteur)
    {
        $request->validate([
            'nom'          => 'required|string|max:255',
            'prenom'       => 'required|string|max:255',
            'numero_piece' => 'required|string|unique:visiteurs,numero_piece,' . $visiteur->id,
            'telephone'    => 'required|string|unique:visiteurs,telephone,' . $visiteur->id,
        ]);

        try {
            DB::beginTransaction();

            $data = $request->except(['photo_base64', 'signature_base64']);
            $data['nom'] = Str::upper($request->nom);
            $data['prenom'] = Str::title($request->prenom);

            if ($request->filled('photo_base64')) {
                if ($visiteur->photo) Storage::disk('public')->delete($visiteur->photo);
                $data['photo'] = $this->storeBase64($request->photo_base64, 'visiteurs');
            }

            if ($request->filled('signature_base64')) {
                if ($visiteur->signature) Storage::disk('public')->delete($visiteur->signature);
                $data['signature'] = $this->storeBase64($request->signature_base64, 'signatures');
            }

            $visiteur->update($data);

            DB::commit();
            return redirect()->route('visiteurs.index')->with('success', 'Mise à jour effectuée.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Update Visiteur Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour.');
        }
    }

    /**
     * 6. ACTIONS
     */
    public function toggleBlock(Visiteur $visiteur)
    {
        $nouveauStatut = ($visiteur->statut === 'actif') ? 'bloque' : 'actif';
        $visiteur->update(['statut' => $nouveauStatut]);
        
        return back()->with('success', "Le visiteur est désormais " . $nouveauStatut);
    }

    public function destroy(Visiteur $visiteur)
    {
        if ($visiteur->photo) Storage::disk('public')->delete($visiteur->photo);
        if ($visiteur->signature) Storage::disk('public')->delete($visiteur->signature);
        
        $visiteur->delete();
        return redirect()->route('visiteurs.index')->with('success', 'Visiteur supprimé.');
    }

    /**
     * 7. UTILITAIRE PRIVÉ : Stockage Base64
     */
    private function storeBase64($base64String, $folder)
    {
        if (empty($base64String) || !Str::contains($base64String, ';base64,')) return null;

        try {
            $parts = explode(',', $base64String);
            $data = base64_decode($parts[1]);
            
            preg_match('/^data:image\/(\w+);base64/', $parts[0], $type);
            $extension = strtolower($type[1] ?? 'png');
            
            $fileName = $folder . '/' . (string) Str::uuid() . '.' . $extension;
            
            Storage::disk('public')->put($fileName, $data);
            return $fileName;
        } catch (\Exception $e) {
            Log::error("Base64 Storage Error: " . $e->getMessage());
            return null;
        }
    }
}