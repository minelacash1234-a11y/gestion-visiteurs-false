<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\{Setting, AuditLog}; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Storage, Cache, DB, Auth, Artisan, Log};
use Carbon\Carbon;

class ParametreController extends Controller
{
    public function index()
    {
        $settingsGrouped = Setting::orderBy('group')->get()->groupBy('group');
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.parametres.index', compact('settingsGrouped', 'settings'));
    }

    public function update(Request $request)
    {
        // 1. Validation ultra-souple pour éviter les blocages invisibles
        $request->validate([
            'logo'               => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'favicon'            => 'nullable|image|mimes:png,ico,x-icon|max:512',
            'primary_color'      => ['nullable', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'session_lifetime'   => 'nullable|integer',
            'max_login_attempts' => 'nullable|integer',
        ]);

        $allSettings = Setting::all();
        $changesCount = 0;

        DB::beginTransaction();
        try {
            foreach ($allSettings as $setting) {
                $key = $setting->key;
                $oldValue = (string)$setting->value;
                $newValue = $oldValue;

                // 2. Gestion des IMAGES
                if ($setting->type === 'image' && $request->hasFile($key)) {
                    if ($oldValue && Storage::disk('public')->exists($oldValue)) {
                        Storage::disk('public')->delete($oldValue);
                    }
                    $newValue = $request->file($key)->store('branding', 'public');
                }

                // 3. Gestion des BOOLEANS
                elseif (in_array($setting->type, ['boolean', 'bool'])) {
                    if ($request->has('group_submitted_' . $setting->group)) {
                        $newValue = $request->has($key) ? '1' : '0';
                    }
                }

                // 4. Gestion des HEURES et TEXTES
                elseif ($request->has($key)) {
                    $inputVal = $request->get($key);
                    
                    if (in_array($setting->type, ['time', 'hour']) || str_contains($key, 'hour') || str_contains($key, 'pause')) {
                        // Normalisation via Carbon pour ignorer les différences de format (ex: 07:30:00 vs 07:30)
                        $newValue = !empty($inputVal) ? Carbon::parse($inputVal)->format('H:i') : null;
                        $oldValueNormalisee = !empty($oldValue) ? Carbon::parse($oldValue)->format('H:i') : null;
                        
                        if ((string)$newValue === (string)$oldValueNormalisee) {
                             continue; 
                        }
                    } else {
                        $newValue = (string)$inputVal;
                    }
                }

                // 5. Sauvegarde DIRECTE (Outrepasser le Mass Assignment)
                if ((string)$oldValue !== (string)$newValue) {
                    $setting->value = $newValue; // Assignation directe
                    $setting->save();            // Enregistrement unitaire
                    
                    $changesCount++;

                    // Log d'audit (si activé)
                    if (class_exists(AuditLog::class)) {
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
                    }

                    Cache::forget("setting.{$key}");
                }
            }

            DB::commit();

            if ($changesCount > 0) {
                // Nettoyage radical du cache pour Windows
                Artisan::call('view:clear');
                Cache::flush(); 
                return back()->with('success', "FCPB : $changesCount paramètres mis à jour avec succès.");
            }

            return back()->with('info', "Aucune modification n'a été détectée.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur Paramètres : " . $e->getMessage());
            return back()->with('error', 'Erreur lors de la sauvegarde : ' . $e->getMessage());
        }
    }
}