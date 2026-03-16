@extends('layouts.principal')

@section('contenu')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="row justify-content-center w-100">
        <div class="col-md-5 col-lg-4">
            
            {{-- Logo FCPB --}}
            <div class="text-center mb-4">
                <img src="{{ asset('img/logo-fcpb.png') }}" alt="Logo FCPB" style="max-height: 90px;">
            </div>

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                {{-- Bandeau de couleur FCPB (Dégradé Vert et Jaune) --}}
                <div style="height: 6px; background: linear-gradient(90deg, #28a745 70%, #ffc107 30%);"></div>
                
                <div class="card-header bg-white border-0 pt-4 text-center">
                    <h4 class="text-success fw-bold mb-0">VÉRIFICATION SÉCURISÉE</h4>
                    <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Double Authentification</small>
                </div>

                <div class="card-body p-4">
                    {{-- Message d'information --}}
                    @if (session('info'))
                        <div class="alert alert-info border-0 small py-2 text-center mb-4">
                            <i class="fas fa-paper-plane me-2"></i> {{ session('info') }}
                        </div>
                    @endif

                    <p class="text-center small text-muted mb-4">
                        Pour sécuriser votre accès, veuillez saisir le code à <strong>6 chiffres</strong> envoyé à votre adresse email professionnelle.
                    </p>

                    <form method="POST" action="{{ route('login.verify.post') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase d-block text-center mb-3">Code de confirmation</label>
                            
                            {{-- Input optimisé pour mobile et UX --}}
                            <input type="text" 
                                   name="code" 
                                   class="form-control form-control-lg text-center fw-bold border-success-subtle @error('code') is-invalid @enderror" 
                                   placeholder="· · · · · ·" 
                                   maxlength="6" 
                                   pattern="[0-9]*" 
                                   inputmode="numeric" 
                                   autocomplete="one-time-code"
                                   style="font-size: 2rem; letter-spacing: 0.5rem; border-width: 2px;"
                                   required 
                                   autofocus>
                            
                            @error('code')
                                <div class="text-danger text-center mt-3 small fw-bold">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-3 fw-bold shadow-sm rounded-pill">
                            <i class="fas fa-shield-alt me-2"></i> VALIDER L'ACCÈS
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="text-decoration-none small text-muted hover-success">
                            <i class="fas fa-arrow-left me-1"></i> Retour à la connexion
                        </a>
                    </div>
                </div>

                <div class="card-footer bg-light border-0 text-center py-3">
                    <div class="small text-muted" style="font-size: 0.75rem;">
                        <i class="far fa-clock me-1"></i> Le code expire dans 15 minutes.
                    </div>
                </div>
            </div>

            <p class="text-center mt-4 text-muted small">
                &copy; {{ date('Y') }} <strong>FCPB</strong> - Sécurité Système.
            </p>
        </div>
    </div>
</div>

<style>
    .hover-success:hover { color: #28a745 !important; transition: 0.3s; }
    .border-success-subtle:focus { 
        box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25); 
        border-color: #28a745 !important; 
    }
</style>
@endsection