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
     * Liste des visiteurs (le plus récent en haut).
     */
    public function index(Request $request)
    {
        $query = Visiteur::query();

        // Recherche multicritère
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('numero_piece', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            });
        }

        // Filtre par type
        if ($request->filled('type')) {
            $query->where('type', Str::lower($request->type));
        }

        /** * TRI : Le plus récent en haut (ID décroissant).
         * Garantit que le visiteur n°1 est le premier créé (en bas de liste).
         */
        $visiteurs = $query->orderBy('id', 'desc')->paginate(10);
        
        // Statistiques pour le Dashboard
        $stats = [
            'total'      => Visiteur::count(),
            'aujourdhui' => Visiteur::whereDate('created_at', Carbon::today())->count(),
            'entreprises'=> Visiteur::whereNotNull('entreprise')
                                    ->where('entreprise', '!=', '')
                                    ->distinct()
                                    ->count('entreprise')
        ];

        return view('visiteurs.index', compact('visiteurs', 'stats'));
    }

    public function create()
    {
        return view('visiteurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'              => 'required|string|max:255',
            'prenom'           => 'required|string|max:255',
            'sexe'             => 'required|string|in:M,F',
            'type_piece'       => 'required|string',
            'numero_piece'     => 'required|string|unique:visiteurs,numero_piece',
            'telephone'        => 'required|string|unique:visiteurs,telephone',
            'email'            => 'nullable|email|unique:visiteurs,email',
            'type'             => 'required|string',
            'photo_base64'     => 'nullable|string',
            'signature_base64' => 'nullable|string',
        ], [
            'numero_piece.unique' => 'Ce numéro de pièce appartient déjà à un visiteur.',
            'telephone.unique'    => 'Ce numéro de téléphone est déjà utilisé.',
            'email.unique'        => 'Cette adresse email est déjà utilisée.',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $data = $request->except(['photo_base64', 'signature_base64']);
                
                $data['nom']    = Str::upper($request->nom);
                $data['prenom'] = Str::title($request->prenom);
                $data['statut'] = 'actif';
                $data['type']   = Str::lower($request->type);

                // Traitement Photo
                if ($request->filled('photo_base64')) {
                    $data['photo'] = $this->storeBase64($request->photo_base64, 'visiteurs');
                }

                // Traitement Signature
                if ($request->filled('signature_base64')) {
                    $data['signature'] = $this->storeBase64($request->signature_base64, 'signatures');
                }

                Visiteur::create($data);

                return redirect()->route('visiteurs.index')->with('success', 'Visiteur enregistré avec succès.');
            });
        } catch (\Exception $e) {
            Log::error("Erreur store visiteur: " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur technique : ' . $e->getMessage());
        }
    }

    public function show(Visiteur $visiteur)
    {
        return view('visiteurs.show', compact('visiteur'));
    }

    public function edit(Visiteur $visiteur)
    {
        return view('visiteurs.edit', compact('visiteur'));
    }

    public function update(Request $request, Visiteur $visiteur)
    {
        $request->validate([
            'nom'          => 'required|string|max:255',
            'prenom'       => 'required|string|max:255',
            'numero_piece' => 'required|string|unique:visiteurs,numero_piece,' . $visiteur->id,
            'telephone'    => 'required|string|unique:visiteurs,telephone,' . $visiteur->id,
            'type'         => 'required|string',
        ]);

        try {
            return DB::transaction(function () use ($request, $visiteur) {
                $data = $request->except(['photo_base64', 'signature_base64']);
                $data['nom'] = Str::upper($request->nom);
                $data['prenom'] = Str::title($request->prenom);
                $data['type'] = Str::lower($request->type);

                // Mise à jour Photo
                if ($request->filled('photo_base64')) {
                    if ($visiteur->photo) Storage::disk('public')->delete($visiteur->photo);
                    $data['photo'] = $this->storeBase64($request->photo_base64, 'visiteurs');
                }

                // Mise à jour Signature
                if ($request->filled('signature_base64')) {
                    if ($visiteur->signature) Storage::disk('public')->delete($visiteur->signature);
                    $data['signature'] = $this->storeBase64($request->signature_base64, 'signatures');
                }

                $visiteur->update($data);
                return redirect()->route('visiteurs.index')->with('success', 'Visiteur mis à jour.');
            });
        } catch (\Exception $e) {
            Log::error("Erreur update visiteur: " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour.');
        }
    }

    /**
     * Correction de l'erreur SQL : Utilisation de 'bloque' sans accent.
     */
    public function toggleBlock(Visiteur $visiteur)
    {
        try {
            $nouveauStatut = ($visiteur->statut === 'actif') ? 'bloque' : 'actif';
            
            $visiteur->update([
                'statut' => $nouveauStatut
            ]);

            $label = ($nouveauStatut === 'bloque') ? 'bloqué' : 'réactivé';
            return back()->with('success', "Le visiteur a été $label avec succès.");
        } catch (\Exception $e) {
            Log::error("Erreur toggleBlock: " . $e->getMessage());
            return back()->with('error', "Impossible de modifier le statut.");
        }
    }

    public function destroy(Visiteur $visiteur)
    {
        try {
            if ($visiteur->photo) Storage::disk('public')->delete($visiteur->photo);
            if ($visiteur->signature) Storage::disk('public')->delete($visiteur->signature);
            
            $visiteur->delete();
            return redirect()->route('visiteurs.index')->with('success', 'Visiteur supprimé.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    private function storeBase64($base64String, $folder)
    {
        if (empty($base64String) || !Str::contains($base64String, ';base64,')) {
            return null;
        }

        try {
            $parts = explode(',', $base64String);
            $data = base64_decode($parts[1]);
            preg_match('/^data:image\/(\w+);base64/', $parts[0], $type);
            $extension = strtolower($type[1] ?? 'png');
            $fileName = $folder . '/' . (string) Str::uuid() . '.' . $extension;
            
            Storage::disk('public')->put($fileName, $data);
            return $fileName;
        } catch (\Exception $e) {
            Log::error("Erreur Base64 [$folder] : " . $e->getMessage());
            return null;
        }
    }
}