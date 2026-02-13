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
                        <i class="fas fa-user-plus me-2"></i> Créer un nouvel utilisateur
                    </h5>
                </div>

                <div class="card-body p-4">
                    {{-- Affichage des erreurs de validation --}}
                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('utilisateurs.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nom & Prénom</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name') }}" placeholder="Ex: Moussa Traoré" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Adresse Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" placeholder="agent@fcpb.bf" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Rôle / Fonction</label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="" disabled selected>Choisir un rôle...</option>
                                    <option value="agent" @selected(old('role') == 'agent')>Agent (Accueil)</option>
                                    <option value="responsable" @selected(old('role') == 'responsable')>Responsable (Sûreté)</option>
                                    <option value="admin" @selected(old('role') == 'admin')>Administrateur</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Statut par défaut</label>
                                <input type="text" class="form-control bg-light" value="Actif" readonly>
                                <input type="hidden" name="status" value="actif">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                </div>
                                <small class="text-muted">Minimum 8 caractères conseillés.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Confirmer le mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-check-double"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('utilisateurs.index') }}" class="btn btn-light border me-2 rounded-pill px-4">Annuler</a>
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