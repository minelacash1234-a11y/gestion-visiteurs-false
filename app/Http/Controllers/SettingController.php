<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Met à jour dynamiquement tous les paramètres du système.
     */
    public function update(Request $request)
    {
        // 1. Récupérer tous les paramètres définis en base de données
        $allSettings = Setting::all();

        try {
            foreach ($allSettings as $setting) {
                $key = $setting->key;

                // --- GESTION DES FICHIERS (LOGO, ETC.) ---
                if ($request->hasFile($key)) {
                    $this->handleFileUpload($key, $request->file($key), $setting);
                    continue;
                }

                // --- GESTION DES CHECKBOXES (BOOLÉENS) ---
                // Si c'est un booléen et qu'il n'est pas dans le request, on force à '0'
                if (in_array($setting->type, ['boolean', 'bool'])) {
                    $value = $request->has($key) ? '1' : '0';
                } 
                else {
                    // Pour les autres types (text, time, color), on prend la valeur ou on ignore si absent
                    if (!$request->has($key)) continue;
                    $value = $request->get($key);
                }

                // --- SAUVEGARDE VIA LE MODÈLE ---
                Setting::set(
                    $key, 
                    $value, 
                    $setting->type, 
                    $setting->group
                );
            }

            // Forcer le rafraîchissement global du cache pour l'affichage immédiat
            Cache::flush();

            return back()->with('success', '✅ Configuration mise à jour avec succès !');

        } catch (\Exception $e) {
            Log::error("Erreur Paramètres : " . $e->getMessage());
            return back()->with('error', '❌ Erreur lors de l\'enregistrement : ' . $e->getMessage());
        }
    }

    /**
     * Gère l'upload sécurisé des fichiers de branding
     */
    private function handleFileUpload($key, $file, $setting)
    {
        // Supprimer l'ancien fichier s'il existe
        if ($setting->value && Storage::disk('public')->exists($setting->value)) {
            Storage::disk('public')->delete($setting->value);
        }

        // Stocker le nouveau fichier dans le dossier 'branding'
        $path = $file->store('branding', 'public');
        
        // Mettre à jour en base
        Setting::set($key, $path, 'image', $setting->group);
    }
}