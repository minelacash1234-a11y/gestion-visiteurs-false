<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditService; // Assurez-vous que ce service existe ou utilisez votre AuditObserver
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ParametreController extends Controller
{
    /**
     * Affiche l'interface de configuration.
     */
    public function index()
    {
        // Récupère les paramètres groupés par leur catégorie pour l'affichage
        $settingsGrouped = Setting::all()->groupBy('group');

        // On passe aussi un tableau simple clé => valeur pour faciliter l'usage dans la vue
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.parametres.index', compact('settingsGrouped', 'settings'));
    }

    /**
     * Met à jour les paramètres de manière dynamique.
     */
    public function update(Request $request)
    {
        // 1. Définition des clés attendues (pour gérer les cases à cocher absentes)
        $expectedKeys = Setting::pluck('key')->toArray();
        $inputs = $request->except(['_token', '_method']);

        DB::beginTransaction();
        try {
            foreach ($expectedKeys as $key) {
                $setting = Setting::where('key', $key)->first();
                if (!$setting) continue;

                $oldValue = $setting->value;
                $newValue = $request->has($key) ? $request->get($key) : null;

                // 2. Gestion spécifique pour les types 'image' (Logo, branding)
                if ($setting->type === 'image' || $key === 'logo') {
                    if ($request->hasFile($key)) {
                        // Supprimer l'ancien fichier s'il existe et n'est pas celui par défaut
                        if ($oldValue && !str_contains($oldValue, 'default')) {
                            $oldPath = str_replace('/storage/', '', $oldValue);
                            Storage::disk('public')->delete($oldPath);
                        }
                        
                        $path = $request->file($key)->store('branding', 'public');
                        $newValue = Storage::url($path);
                    } else {
                        $newValue = $oldValue; // Garder l'ancien si pas de nouveau fichier
                    }
                }

                // 3. Gestion des booléens/checkboxes (ex: email_notifications)
                // Si la clé est attendue mais absente du request, c'est que c'est une checkbox décochée
                if (in_array($key, ['email_notifications']) && !$request->has($key)) {
                    $newValue = '0';
                }

                // 4. Mise à jour si la valeur a réellement changé
                if ($oldValue !== $newValue && $newValue !== null) {
                    $setting->update(['value' => $newValue]);

                    // 5. Journalisation d'audit (AuditService ou manuel)
                    if (class_exists(AuditService::class)) {
                        AuditService::log(
                            "UPDATE_SETTING", 
                            $setting, 
                            ['key' => $key, 'old' => $oldValue], 
                            ['key' => $key, 'new' => $newValue]
                        );
                    }

                    // 6. Nettoyage du cache global et spécifique
                    Cache::forget("setting.{$key}");
                }
            }

            DB::commit();
            
            // On vide le cache de la vue pour forcer le rafraîchissement des paramètres globaux
            Cache::flush(); 

            return back()->with('success', 'Toutes les configurations ont été mises à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }
}