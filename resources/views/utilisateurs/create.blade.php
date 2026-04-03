@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex align-items-center">
                    {{-- Correction : Utilisation de la route admin index --}}
                    <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-sm btn-light me-3 border rounded-circle">
                        <i class="fas fa-arrow-left text-muted"></i>
                    </a>
                    <h5 class="mb-0 text-success fw-bold">
                        <i class="fas fa-user-plus me-2"></i> Créer un nouvel utilisateur
                    </h5>
                </div>

                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm border-0 mb-4">
                            <div class="d-flex">
                                <i class="fas fa-exclamation-circle me-2 mt-1"></i>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.utilisateurs.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                {{-- Correction : Remplacement de 'name' par 'nom_complet' pour correspondre au modèle User --}}
                                <label class="form-label fw-bold">Nom & Prénom <span class="text-danger">*</span></label>
                                <input type="text" name="nom_complet" class="form-control @error('nom_complet') is-invalid @enderror" 
                                       value="{{ old('nom_complet') }}" placeholder="Ex: SAWADOGO INOUSSA" required>
                                @error('nom_complet')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Adresse Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" placeholder="exemple@gmail.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Rôle / Fonction <span class="text-danger">*</span></label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="" disabled selected>Choisir un rôle...</option>
                                    <option value="agent" @selected(old('role') == 'agent')>Agent (Accueil)</option>
                                    <option value="responsable" @selected(old('role') == 'responsable')>Responsable (Sûreté)</option>
                                    <option value="superviseur" @selected(old('role') == 'superviseur')>Superviseur</option>
                                    <option value="admin" @selected(old('role') == 'admin')>Administrateur</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Statut par défaut</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-success"><i class="fas fa-check-circle"></i></span>
                                    <input type="text" class="form-control bg-light" value="Actif" readonly>
                                </div>
                                {{-- Correction : 'active' au lieu de 'actif' pour la cohérence base de données --}}
                                <input type="hidden" name="status" value="active">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Mot de passe <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text bg-light @error('password') border-danger text-danger @enderror">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" name="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           required autocomplete="new-password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Minimum 8 caractères.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Confirmer le mot de passe <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-check-double"></i></span>
                                    <input type="password" name="password_confirmation" 
                                           class="form-control" required autocomplete="new-password">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-light border me-2 rounded-pill px-4">Annuler</a>
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                                <i class="fas fa-save me-1"></i> Enregistrer l'utilisateur
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection