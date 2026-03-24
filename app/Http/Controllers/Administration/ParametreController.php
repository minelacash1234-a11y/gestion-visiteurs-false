<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\AuditLog; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ParametreController extends Controller
{
    /**
     * Affiche l'interface de configuration.
     */
    public function index()
    {
        // Récupère les paramètres groupés par leur catégorie
        $settingsGrouped = Setting::orderBy('group')->get()->groupBy('group');

        // Tableau simple clé => valeur
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.parametres.index', compact('settingsGrouped', 'settings'));
    }

    /**
     * Met à jour les paramètres de manière dynamique.
     */
    public function update(Request $request)
    {
        // 1. Pré-validation pour les fichiers
        $request->validate([
            'logo'     => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'favicon'  => 'nullable|image|mimes:png,ico,x-icon|max:512',
            'app_logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $allSettings = Setting::all();

        DB::beginTransaction();
        try {
            foreach ($allSettings as $setting) {
                $key = $setting->key;
                $oldValue = $setting->value;
                $newValue = $oldValue;

                // 2. Gestion spécifique pour les IMAGES
                if ($setting->type === 'image' || in_array($key, ['logo', 'favicon', 'app_logo'])) {
                    if ($request->hasFile($key)) {
                        if ($oldValue && !str_contains($oldValue, 'default') && Storage::disk('public')->exists($oldValue)) {
                            Storage::disk('public')->delete($oldValue);
                        }
                        $path = $request->file($key)->store('branding', 'public');
                        $newValue = $path; 
                    }
                }

                // 3. Gestion des BOOLEANS
                elseif ($setting->type === 'boolean' || $setting->type === 'bool') {
                    $newValue = $request->has($key) ? '1' : '0';
                }

                // 4. Gestion des TEXTES / HEURES
                else {
                    if ($request->has($key)) {
                        $newValue = $request->get($key);
                        
                        // SÉCURITÉ : Si c'est un champ d'heure, on s'assure qu'il est au format HH:mm
                        // pour éviter les bugs de comparaison dans les autres contrôleurs (Visite/RDV)
                        if (str_contains($key, 'time') || str_contains($key, 'hour')) {
                             $newValue = date('H:i', strtotime($newValue));
                        }
                    }
                }

                // 5. Mise à jour uniquement si changement détecté
                if ((string)$oldValue !== (string)$newValue) {
                    $setting->update(['value' => $newValue]);

                    // 6. Journalisation d'audit
                    AuditLog::create([
                        'user_id'    => Auth::id(),
                        'action'     => 'UPDATE_SETTING',
                        'table_name' => 'settings',
                        'record_id'  => $setting->id,
                        'old_values' => json_encode(['key' => $key, 'value' => $oldValue]),
                        'new_values' => json_encode(['key' => $key, 'value' => $newValue]),
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                    ]);

                    // Nettoyage du cache individuel
                    Cache::forget("setting.{$key}");
                }
            }

            DB::commit();
            
            // 7. NETTOYAGE CRITIQUE : On vide TOUT le cache de l'application
            // Cela force le contrôleur des Visites à relire les heures en base de données.
            Cache::flush(); 

            return back()->with('success', 'Configurations mises à jour. Les nouveaux horaires sont désormais actifs sur tout le système.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }
}