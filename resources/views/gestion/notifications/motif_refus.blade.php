@extends('layouts.principal')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            
            {{-- Alertes de validation --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-3 shadow-sm border-0" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                {{-- Header Premium FCPB --}}
                <div class="card-header-fcpb text-center py-4">
                    <div class="logo-container mb-3">
                        <img src="{{ asset('img/logo-fcpb.png') }}" alt="Logo FCPB" class="fcpb-logo shadow-sm">
                    </div>
                    <h5 class="text-white fw-bold mb-0">
                        <i class="fas fa-clipboard-check me-2"></i>Gérer la demande
                    </h5>
                </div>

                <div class="card-body p-4 p-md-5">
                    {{-- Badge d'information Visiteur --}}
                    <div class="visitor-badge mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <div class="icon-circle bg-fcpb-light text-fcpb me-3">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Visiteur</small>
                                <span class="fw-bold">{{ $rdv->visiteur->nom }} {{ $rdv->visiteur->prenom }}</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-fcpb-light text-fcpb me-3">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Date prévue</small>
                                <span class="fw-bold">{{ \Carbon\Carbon::parse($rdv->date_rendez_vous)->format('d/m/Y') }} à {{ substr($rdv->heure_debut, 0, 5) }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Sélecteur d'action Moderne (Pills) --}}
                    <div class="action-selector mb-4">
                        <ul class="nav nav-pills nav-justified bg-light p-1 rounded-pill" id="decisionTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active rounded-pill fw-bold py-2" id="refuse-tab" data-bs-toggle="tab" data-bs-target="#refuse" type="button" role="tab">
                                    <i class="fas fa-times-circle me-1"></i> Refuser
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill fw-bold py-2" id="repro-tab" data-bs-toggle="tab" data-bs-target="#repro" type="button" role="tab">
                                    <i class="fas fa-clock me-1"></i> Reprogrammer
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content pt-2" id="decisionTabContent">
                        {{-- FORMULAIRE DE REFUS --}}
                        <div class="tab-pane fade show active" id="refuse" role="tabpanel">
                            <form action="{{ route('rendez_vous.validerRefus', $rdv->id) }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label for="motif" class="form-label fw-bold">Pourquoi refusez-vous ?</label>
                                    <textarea name="motif" id="motif" class="form-control border-2 @error('motif') is-invalid @enderror" 
                                              rows="4" placeholder="Indiquez le motif ici..." required>{{ old('motif') }}</textarea>
                                    @error('motif') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-danger btn-lg rounded-3 shadow-sm py-3 fw-bold">
                                        CONFIRMER LE REFUS
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- FORMULAIRE DE REPROGRAMMATION --}}
                        <div class="tab-pane fade" id="repro" role="tabpanel">
                            <form action="{{ route('rendez_vous.validerReprogrammation', $rdv->id) }}" method="POST" id="reproForm">
                                @csrf
                                <div class="row g-3 mb-4">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fw-bold">Nouvelle date</label>
                                        <input type="date" name="nouvelle_date" id="nouvelle_date" class="form-control border-2" 
                                               min="{{ date('Y-m-d') }}" value="{{ old('nouvelle_date') }}" required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fw-bold">Nouvelle heure</label>
                                        <input type="time" name="nouvelle_heure" id="nouvelle_heure" class="form-control border-2" 
                                               value="{{ old('nouvelle_heure') }}" required>
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-fcpb btn-lg rounded-3 shadow-sm py-3 fw-bold text-white">
                                        PROPOSER CE CRÉNEAU
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @auth
                    <div class="text-center mt-4 pt-2">
                        <a href="{{ route('rendez_vous.index') }}" class="text-decoration-none text-muted small fw-bold text-uppercase">
                            <i class="fas fa-chevron-left"></i> Retour à la liste
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
            
            <p class="text-center mt-4 text-muted small">
                <i class="fas fa-info-circle me-1"></i> Notification automatique envoyée au visiteur après validation.
            </p>
        </div>
    </div>
</div>

<style>
    /* Identité FCPB */
    :root {
        --fcpb-green: #008751;
        --fcpb-dark: #006b40;
    }

    .card-header-fcpb {
        background: linear-gradient(135deg, var(--fcpb-green) 0%, var(--fcpb-dark) 100%);
    }

    .btn-fcpb {
        background-color: var(--fcpb-green);
        border: none;
    }

    .btn-fcpb:hover {
        background-color: var(--fcpb-dark);
    }

    .text-fcpb { color: var(--fcpb-green); }
    .bg-fcpb-light { background-color: rgba(0, 135, 81, 0.1); }

    /* Logo Styling */
    .fcpb-logo {
        max-width: 85px;
        background: white;
        padding: 8px;
        border-radius: 12px;
    }

    /* Badge Visiteur */
    .visitor-badge {
        background-color: #fcfcfc;
        border: 1px solid #eee;
        border-left: 5px solid var(--fcpb-green);
        border-radius: 12px;
        padding: 15px;
    }

    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Onglets / Pills */
    .nav-pills .nav-link { color: #6c757d; transition: all 0.3s; }
    .nav-pills .nav-link.active#refuse-tab { background-color: #dc3545 !important; color: white !important; }
    .nav-pills .nav-link.active#repro-tab { background-color: var(--fcpb-green) !important; color: white !important; }

    /* Form Fields */
    .form-control:focus {
        border-color: var(--fcpb-green);
        box-shadow: 0 0 0 0.25rem rgba(0, 135, 81, 0.1);
    }

    /* Animation */
    .tab-pane { animation: fadeIn 0.4s ease; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const reproForm = document.getElementById('reproForm');
        if(reproForm) {
            reproForm.onsubmit = function(e) {
                const dateVal = new Date(document.getElementById('nouvelle_date').value);
                const heureVal = document.getElementById('nouvelle_heure').value;
                const day = dateVal.getDay(); 

                // 1. Week-end (0=Dimanche, 6=Samedi)
                if(day === 6 || day === 0) {
                    alert("🚫 Les bureaux sont fermés le samedi et le dimanche.");
                    e.preventDefault(); return false;
                }

                // 2. Horaires d'ouverture
                if(heureVal < "08:00" || heureVal >= "16:00") {
                    alert("🚫 Les rendez-vous sont possibles uniquement entre 08h00 et 16h00.");
                    e.preventDefault(); return false;
                }

                // 3. Pause déjeuner
                if(heureVal >= "12:30" && heureVal < "13:30") {
                    alert("🚫 Pas de rendez-vous entre 12h30 et 13h30 (pause déjeuner).");
                    e.preventDefault(); return false;
                }
            };
        }
    });
</script>
@endpush
@endsection