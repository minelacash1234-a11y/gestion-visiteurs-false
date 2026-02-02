<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ParametreController extends Controller
{
    /**
     * Affiche l'interface de configuration organisée par groupes.
     */
    public function index()
    {
        // Récupère tous les paramètres groupés par leur catégorie (general, visite, etc.)
        $settingsGrouped = Setting::all()->groupBy('group');

        return view('admin.parametres.index', compact('settingsGrouped'));
    }

    /**
     * Met à jour les paramètres de manière dynamique.
     */
    public function update(Request $request)
    {
        // On récupère uniquement les données qui ne sont pas des jetons de sécurité
        $inputs = $request->except(['_token', '_method']);

        DB::beginTransaction();
        try {
            foreach ($inputs as $key => $value) {
                $setting = Setting::where('key', $key)->first();

                if (!$setting) continue;

                $oldValue = $setting->value;

                // 1. Gestion spécifique pour les téléchargements d'images (Logo, etc.)
                if ($setting->type === 'image' && $request->hasFile($key)) {
                    // Supprimer l'ancien logo si ce n'est pas le logo par défaut
                    if ($oldValue && !str_contains($oldValue, 'default')) {
                        Storage::disk('public')->delete(str_replace('/storage/', '', $oldValue));
                    }
                    
                    $path = $request->file($key)->store('branding', 'public');
                    $value = Storage::url($path);
                }

                // 2. Mise à jour si la valeur a changé
                if ($oldValue !== $value) {
                    $setting->update(['value' => $value]);

                    // 3. Enregistrement dans le journal d'audit
                    AuditService::log(
                        "UPDATE_SETTING", 
                        $setting, 
                        ['key' => $key, 'val' => $oldValue], 
                        ['key' => $key, 'val' => $value]
                    );

                    // 4. Nettoyage du cache pour ce paramètre précis
                    Cache::forget("setting.{$key}");
                }
            }

            DB::commit();
            return back()->with('success', 'Toutes les configurations ont été mises à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }
}