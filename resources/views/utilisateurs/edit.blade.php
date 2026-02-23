@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex align-items-center">
                    <a href="{{ route('utilisateurs.index') }}" class="btn btn-sm btn-light me-3">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h5 class="mb-0 text-success">
                        <i class="fas fa-user-edit me-2"></i> Modifier l'utilisateur : {{ $utilisateur->name }}
                    </h5>
                </div>

                <div class="card-body p-4">
                    {{-- Affichage des erreurs de validation --}}
                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('utilisateurs.update', $utilisateur->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">Nom & Prénom</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $utilisateur->name) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">Adresse Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $utilisateur->email) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">Rôle / Fonction</label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror">
                                    <option value="agent" @selected(old('role', $utilisateur->role) == 'agent')>Agent (Accueil/Bureaux)</option>
                                    <option value="responsable" @selected(old('role', $utilisateur->role) == 'responsable')>Responsable (Analyses)</option>
                                    <option value="admin" @selected(old('role', $utilisateur->role) == 'admin')>Administrateur (Système)</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">Statut du compte</label>
                                {{-- Correction : 'statut' au lieu de 'status' pour correspondre au Controller --}}
                                <select name="statut" class="form-select @error('statut') is-invalid @enderror">
                                    <option value="actif" @selected(old('statut', $utilisateur->statut) == 'actif')>Actif</option>
                                    <option value="inactif" @selected(old('statut', $utilisateur->statut) == 'inactif')>Inactif / Suspendu</option>
                                </select>
                            </div>
                        </div>

                        {{-- Section mot de passe optionnelle --}}
                        <hr class="my-4 text-muted">
                        <p class="small text-muted mb-3"><i class="fas fa-key me-1"></i> Laisser vide pour conserver le mot de passe actuel.</p>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">Nouveau mot de passe</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">Confirmer le mot de passe</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="alert alert-info mt-3 border-0 shadow-sm" style="font-size: 0.85rem; background-color: #e7f3ff;">
                            <i class="fas fa-info-circle me-1 text-primary"></i> 
                            Toute modification sera tracée dans le menu <strong>Audit & Logs</strong> avec votre identifiant.
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('utilisateurs.index') }}" class="btn btn-light border me-2 rounded-pill px-4 text-muted">Annuler</a>
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                                <i class="fas fa-save me-1"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection