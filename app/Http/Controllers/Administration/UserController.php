<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Liste des utilisateurs avec pagination.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('admin.utilisateurs.index', compact('users'));
    }

    /**
     * Enregistre un nouvel utilisateur (Agent/Superviseur).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role'     => ['required', 'in:admin,superviseur,agent'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        DB::beginTransaction();
        try {
            // Correction ici : On utilise 'status' => 'actif' au lieu de 'is_active' => true
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'role'     => $validated['role'],
                'password' => Hash::make($validated['password']),
                'status'   => 'actif', 
            ]);

            // Log de l'audit
            if (class_exists(AuditService::class)) {
                AuditService::log("USER_CREATED", $user, null, $user->toArray());
            }

            DB::commit();
            return back()->with('success', "Le compte de {$user->name} a été créé avec succès et est actif.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', "Erreur lors de la création : " . $e->getMessage());
        }
    }

    /**
     * Met à jour les informations d'un utilisateur.
     */
    public function update(Request $request, User $utilisateur)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $utilisateur->id],
            'role'  => ['required', 'in:admin,superviseur,agent'],
            // On peut aussi valider le status s'il est présent dans le formulaire
            'status' => ['nullable', 'in:actif,inactif'],
        ]);

        $oldData = $utilisateur->toArray();
        $utilisateur->update($validated);
        
        if (class_exists(AuditService::class)) {
            AuditService::log("USER_UPDATED", $utilisateur, $oldData, $utilisateur->toArray());
        }

        return back()->with('success', "Informations mises à jour.");
    }

    /**
     * Active ou Désactive un compte utilisateur.
     */
    public function toggleStatus(User $utilisateur)
    {
        // Empêcher un admin de se désactiver lui-même
        if (auth()->id() === $utilisateur->id) {
            return back()->with('error', "Vous ne pouvez pas désactiver votre propre compte.");
        }

        // Logique de bascule entre 'actif' et 'inactif'
        $newStatus = ($utilisateur->status === 'actif') ? 'inactif' : 'actif';
        $utilisateur->update(['status' => $newStatus]);

        $action = ($newStatus === 'actif') ? "USER_ACTIVATED" : "USER_DEACTIVATED";
        
        if (class_exists(AuditService::class)) {
            AuditService::log($action, $utilisateur);
        }

        return back()->with('info', "Le statut de l'utilisateur est désormais : " . ucfirst($newStatus));
    }

    /**
     * Supprime un utilisateur.
     */
    public function destroy(User $utilisateur)
    {
        if (auth()->id() === $utilisateur->id) {
            return back()->with('error', "Suppression impossible de votre propre compte.");
        }

        if (class_exists(AuditService::class)) {
            AuditService::log("USER_DELETED", $utilisateur, $utilisateur->toArray(), null);
        }
        
        $utilisateur->delete();

        return back()->with('success', "Utilisateur supprimé définitivement.");
    }
}