<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\{Setting, AuditLog}; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Storage, Cache, DB, Auth, Artisan, Log};
use Carbon\Carbon;

class ParametreController extends Controller
{
    /**
     * Affiche la page des paramètres.
     */
    public function index()
    {
        // On récupère tout groupé par 'group' pour l'affichage par onglets
        $settingsGrouped = Setting::orderBy('group')->get()->groupBy('group');
        
        // On garde un tableau simple pour des accès rapides si besoin dans la vue
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.parametres.index', compact('settingsGrouped', 'settings'));
    }

    /**
     * Met à jour les paramètres de manière dynamique.
     */
    public function update(Request $request)
    {
        // 1. Validation : On adapte aux clés réelles de ta base
        $request->validate([
            'logo'               => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'favicon'            => 'nullable|image|mimes:png,ico,x-icon|max:512',
            'primary_color'      => ['nullable', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'secondary_color'    => ['nullable', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'session_lifetime'   => 'nullable|integer',
        ]);

        $allSettings = Setting::all();
        $changesCount = 0;

        DB::beginTransaction();
        try {
            foreach ($allSettings as $setting) {
                $key = $setting->key;
                $oldValue = (string)$setting->value;
                $newValue = $oldValue;

                // 2. Gestion des IMAGES (Logo, Favicon)
                if ($setting->type === 'image' && $request->hasFile($key)) {
                    // Supprimer l'ancien fichier s'il existe
                    if ($oldValue && Storage::disk('public')->exists($oldValue)) {
                        Storage::disk('public')->delete($oldValue);
                    }
                    // Stockage dans public/storage/branding
                    $newValue = $request->file($key)->store('branding', 'public');
                }

                // 3. Gestion des BOOLEANS (Switchs)
                // On utilise le champ caché 'group_submitted_' pour savoir si la checkbox non-cochée doit passer à 0
                elseif (in_array($setting->type, ['boolean', 'bool'])) {
                    if ($request->has('group_submitted_' . $setting->group)) {
                        $newValue = $request->has($key) ? '1' : '0';
                    } else {
                        continue; 
                    }
                }

                // 4. Gestion des HEURES et TEXTES
                elseif ($request->has($key)) {
                    $inputVal = $request->get($key);
                    
                    if (in_array($setting->type, ['time', 'hour']) || str_contains($key, 'hour') || str_contains($key, 'pause')) {
                        // Normalisation H:i pour éviter les faux changements (ex: 08:00:00 vs 08:00)
                        $newValue = !empty($inputVal) ? Carbon::parse($inputVal)->format('H:i') : null;
                        $oldValueNormalisee = !empty($oldValue) ? Carbon::parse($oldValue)->format('H:i') : null;
                        
                        if ((string)$newValue === (string)$oldValueNormalisee) {
                             continue; 
                        }
                    } else {
                        $newValue = (string)$inputVal;
                    }
                } else {
                    continue;
                }

                // 5. Sauvegarde si changement détecté
                if ((string)$oldValue !== (string)$newValue) {
                    $setting->value = $newValue;
                    $setting->save();
                    
                    $changesCount++;

                    // Log d'audit (Action traçable)
                    if (class_exists(AuditLog::class)) {
                        try {
                            AuditLog::create([
                                'user_id'    => Auth::id() ?? 0,
                                'action'     => 'UPDATE_SETTING',
                                'table_name' => 'settings',
                                'record_id'  => $setting->id,
                                'old_values' => json_encode(['key' => $key, 'val' => $oldValue]),
                                'new_values' => json_encode(['key' => $key, 'val' => $newValue]),
                                'ip_address' => $request->ip(),
                                'user_agent' => $request->userAgent(),
                            ]);
                        } catch (\Exception $e) {
                            Log::warning("Log d'audit Paramètres : " . $e->getMessage());
                        }
                    }

                    // Nettoyage du cache individuel pour cette clé
                    Cache::forget("setting.{$key}");
                }
            }

            DB::commit();

            if ($changesCount > 0) {
                // On vide le cache global de l'application pour forcer la mise à jour des couleurs/logo
                Artisan::call('view:clear');
                Cache::flush(); 
                return back()->with('success', "FCPB : $changesCount paramètre(s) mis à jour avec succès.");
            }

            return back()->with('info', "Aucune modification n'a été apportée.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur Critique Paramètres : " . $e->getMessage());
            return back()->with('error', 'Erreur système : ' . $e->getMessage());
        }
    }
}