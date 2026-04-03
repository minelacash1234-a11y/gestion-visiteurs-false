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
        // 1. Récupérer tous les paramètres pour boucler sur les clés existantes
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
                // On vérifie les types booléens pour gérer le cas "décoché" (qui n'envoie rien en POST)
                if (in_array($setting->type, ['boolean', 'bool', 'switch'])) {
                    $value = $request->has($key) ? '1' : '0';
                } 
                else {
                    // Pour les autres types (text, time, color, footer_text), on vérifie la présence
                    if (!$request->has($key)) {
                        continue;
                    }
                    $value = $request->get($key);
                }

                // --- SAUVEGARDE ---
                // On met à jour directement l'objet pour déclencher d'éventuels événements de modèle
                $setting->update(['value' => $value]);
            }

            // 2. GESTION DU CACHE (CRUCIAL POUR LE PIED DE PAGE)
            // On supprime la clé spécifique utilisée dans AppServiceProvider
            Cache::forget('app_settings_global');
            
            // On nettoie aussi les anciennes clés par sécurité
            Cache::forget('settings_all');

            return back()->with('success', '✅ Configuration mise à jour avec succès !');

        } catch (\Exception $e) {
            Log::error("Erreur Paramètres FCPB : " . $e->getMessage());
            return back()->with('error', '❌ Erreur lors de l\'enregistrement : ' . $e->getMessage());
        }
    }

    /**
     * Gère l'upload sécurisé des fichiers de branding
     */
    private function handleFileUpload($key, $file, $setting)
    {
        try {
            // Validation basique pour les images
            if (!str_starts_with($file->getMimeType(), 'image/')) {
                return;
            }

            // Supprimer l'ancien fichier s'il existe
            if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                Storage::disk('public')->delete($setting->value);
            }

            // Stocker proprement avec un nom unique dans 'branding'
            $path = $file->store('branding', 'public');
            
            $setting->update([
                'value' => $path,
                'type'  => 'image'
            ]);

        } catch (\Exception $e) {
            Log::error("Erreur Upload Fichier ($key) : " . $e->getMessage());
            throw $e;
        }
    }
}