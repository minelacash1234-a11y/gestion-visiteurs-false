@extends('layouts.principal')

@section('contenu')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="row justify-content-center w-100">
        <div class="col-md-5 col-lg-4">
            {{-- Logo FCPB --}}
            <div class="text-center mb-4">
                <img src="{{ asset('img/logo-fcpb.png') }}" alt="Logo FCPB" style="max-height: 100px;">
            </div>

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                {{-- Bandeau de couleur FCPB --}}
                <div style="height: 5px; background: linear-gradient(90deg, #28a745 70%, #ffc107 30%);"></div>
                
                <div class="card-header bg-white border-0 pt-4 text-center">
                    <h4 class="text-success fw-bold mb-0">PAGE DE CONNEXION</h4>
                    <small class="text-muted">Système de Gestion des Visiteurs</small>
                </div>

                <div class="card-body p-4">
                    {{-- Alertes de succès ou d'info --}}
                    @if (session('info'))
                        <div class="alert alert-info border-0 small py-2 mb-3">
                            <i class="fas fa-info-circle me-2"></i> {{ session('info') }}
                        </div>
                    @endif

                    {{-- Alerte d'erreur générale (Identifiants ou Captcha) --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 small py-2 mb-3">
                            <i class="fas fa-exclamation-circle me-2"></i> 
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        {{-- Champ Email --}}
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Adresse Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-success-subtle"><i class="fas fa-envelope text-success"></i></span>
                                <input type="email" name="email" class="form-control border-success-subtle" 
                                       value="{{ old('email') }}" required autofocus placeholder="nom@fcpb.bf">
                            </div>
                        </div>

                        {{-- Champ Mot de passe --}}
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <label class="form-label small fw-bold text-muted text-uppercase">Mot de passe</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="small text-success text-decoration-none">Oublié ?</a>
                                @endif
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-success-subtle"><i class="fas fa-lock text-success"></i></span>
                                <input type="password" name="password" id="password" class="form-control border-success-subtle" required placeholder="••••••••">
                                <button class="btn btn-outline-success border-success-subtle" type="button" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        {{-- --- BLOC RECAPTCHA MANUEL (Sans package) --- --}}
                        <div class="mb-3 d-flex flex-column align-items-center">
                            <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                        </div>
                        {{-- -------------------------------------------- --}}

                        {{-- Se souvenir de moi --}}
                        <div class="mb-4 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label small text-muted" for="remember">Se souvenir de moi</label>
                        </div>

                        {{-- Bouton de connexion --}}
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow-sm rounded-pill">
                            <i class="fas fa-sign-in-alt me-2"></i>SE CONNECTER
                        </button>
                    </form>
                    
                    <hr class="my-4 opacity-25">
                    
                    <p class="mb-0 text-center small text-muted">
                        Pas encore de compte ? <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Créer un compte</a>
                    </p>
                </div>

                <div class="card-footer bg-light border-0 text-center py-3">
                    <div class="small text-muted fw-medium">
                        <i class="far fa-clock me-1 text-success"></i> Heures de service
                    </div>
                    <div class="small text-muted" style="font-size: 0.75rem;">
                        08h00 - 12h30 | 13h30 - 16h00
                    </div>
                </div>
            </div>
            
            <p class="text-center mt-4 text-muted small">
                &copy; {{ date('Y') }} <strong>FCPB</strong> - Tous droits réservés.
            </p>
        </div>
    </div>
</div>

{{-- Script reCAPTCHA direct via Google --}}
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
@endsection