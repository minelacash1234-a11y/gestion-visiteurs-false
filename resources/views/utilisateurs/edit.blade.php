@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-sm btn-light me-3 border rounded-circle">
                            <i class="fas fa-arrow-left text-success"></i>
                        </a>
                        <h5 class="mb-0 text-success fw-bold">
                            <i class="fas fa-user-edit me-2"></i> Modifier l'utilisateur : {{ $utilisateur->nom_complet }}
                        </h5>
                    </div>
                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">ID #{{ $utilisateur->id }}</span>
                </div>

                <div class="card-body p-4">
                    {{-- Affichage des erreurs de validation --}}
                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm border-0 mb-4">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-exclamation-triangle me-2"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.utilisateurs.update', $utilisateur->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            {{-- Informations Identité --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Nom & Prénom</label>
                                <input type="text" name="nom_complet" class="form-control border-success-subtle @error('nom_complet') is-invalid @enderror" 
                                       value="{{ old('nom_complet', $utilisateur->nom_complet) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Adresse Email</label>
                                <input type="email" name="email" class="form-control border-success-subtle @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $utilisateur->email) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Rôle / Fonction</label>
                                <select name="role" class="form-select border-success-subtle @error('role') is-invalid @enderror">
                                    <option value="agent" @selected(old('role', $utilisateur->role) == 'agent')>Agent (Accueil/Bureaux)</option>
                                    <option value="responsable" @selected(old('role', $utilisateur->role) == 'responsable')>Responsable (Analyses)</option>
                                    <option value="superviseur" @selected(old('role', $utilisateur->role) == 'superviseur')>Superviseur</option>
                                    <option value="admin" @selected(old('role', $utilisateur->role) == 'admin')>Administrateur (Système)</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Statut du compte</label>
                                <select name="status" class="form-select border-success-subtle @error('status') is-invalid @enderror">
                                    {{-- Synchronisation avec la base de données : value="active" --}}
                                    <option value="active" @selected(old('status', $utilisateur->status) == 'active')>Actif</option>
                                    <option value="inactive" @selected(old('status', $utilisateur->status) == 'inactive')>Inactif / Suspendu</option>
                                </select>
                            </div>

                            {{-- Section Mot de Passe --}}
                            <div class="col-12 mt-4">
                                <div class="p-3 rounded-3 border-start border-4 border-success bg-light">
                                    <h6 class="fw-bold mb-1 text-dark"><i class="fas fa-key me-2 text-success"></i>Sécurité du compte</h6>
                                    <p class="small text-muted mb-3">Laissez vide pour conserver le mot de passe actuel.</p>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Nouveau mot de passe</label>
                                            <div class="input-group">
                                                <input type="password" name="password" id="password" 
                                                       class="form-control border-success-subtle @error('password') is-invalid @enderror" 
                                                       autocomplete="new-password">
                                                <button class="btn btn-outline-success border-success-subtle" type="button" onclick="togglePassword('password')">
                                                    <i class="fas fa-eye" id="eye-password"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Confirmer le mot de passe</label>
                                            <div class="input-group">
                                                <input type="password" name="password_confirmation" id="password_confirmation" 
                                                       class="form-control border-success-subtle" 
                                                       autocomplete="new-password">
                                                <button class="btn btn-outline-success border-success-subtle" type="button" onclick="togglePassword('password_confirmation')">
                                                    <i class="fas fa-eye" id="eye-password_confirmation"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Information Audit --}}
                        <div class="alert alert-info mt-4 border-0 shadow-sm d-flex align-items-center" style="background-color: #f0fdf4; color: #166534;">
                            <i class="fas fa-info-circle me-3 fa-lg text-success opacity-75"></i> 
                            <div class="small">
                                Toute modification sera enregistrée dans les <strong>journaux d'audit</strong> avec votre adresse IP ({{ request()->ip() }}).
                            </div>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="d-flex justify-content-end mt-4 gap-2">
                            <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-light border rounded-pill px-4 text-muted">Annuler</a>
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                                <i class="fas fa-save me-1"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById('eye-' + inputId);
        
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
@endsection