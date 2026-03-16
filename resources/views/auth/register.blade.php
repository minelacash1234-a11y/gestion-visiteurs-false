@extends('layouts.principal')

@section('contenu')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <img src="{{ asset('img/logo-fcpb.png') }}" alt="Logo FCPB" style="height: 80px;" class="mb-3">
                <h3 class="fw-bold text-uppercase" style="color: #006633;">FCPB - Inscription</h3>
                <p class="text-muted small">Création d'un nouveau compte agent</p>
            </div>

            <div class="card shadow-lg border-0" style="border-top: 5px solid #006633 !important;">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nom complet</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                <input type="text" name="name" value="{{ old('name') }}" 
                                    class="form-control @error('name') is-invalid @enderror" 
                                    placeholder="Ex: SONDE Mohamed" required autofocus>
                            </div>
                            @error('name')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Adresse Email Professionnelle</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" value="{{ old('email') }}" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    placeholder="nom@fcpb.bf" required>
                            </div>
                            @error('email')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Mot de passe</label>
                                <input type="password" name="password" 
                                    class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Confirmation</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Rôle assigné</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-shield-alt"></i></span>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="" selected disabled>Choisir un rôle...</option>
                                    <option value="admin">Administrateur</option>
                                    <option value="agent">Agent d'accueil</option>
                                    <option value="responsable">Responsable de service</option>
                                </select>
                            </div>
                            @error('role')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-lg w-100 text-white shadow-sm" 
                            style="background-color: #006633; border: none;">
                            <i class="fas fa-user-plus me-2"></i> CRÉER LE COMPTE
                        </button>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="text-decoration-none small text-success">
                                Déjà un compte ? Se connecter
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <small class="text-muted">&copy; {{ date('Y') }} Faîtière des Caisses Populaires du Burkina</small>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8f9fa; }
    .card { border-radius: 15px; }
    .form-control:focus, .form-select:focus {
        border-color: #006633;
        box-shadow: 0 0 0 0.25rem rgba(0, 102, 51, 0.25);
    }
</style>
@endsection