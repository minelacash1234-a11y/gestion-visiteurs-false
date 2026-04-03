@extends('layouts.principal')

@section('title', 'Détails de l\'Alerte')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                {{-- En-tête coloré selon le statut --}}
                <div class="p-4 {{ $alerte->est_resolue ? 'bg-success text-white' : 'bg-danger text-white' }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge bg-white text-dark mb-2 text-uppercase px-3">Ticket #{{ $alerte->id }}</span>
                            <h3 class="fw-bold mb-0">{{ $alerte->titre }}</h3>
                        </div>
                        <div class="text-end">
                            <h5 class="mb-0 fw-bold">{{ $alerte->est_resolue ? 'RÉSOLU' : 'EN COURS' }}</h5>
                            <small class="opacity-75">Statut de l'incident</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        {{-- Infos Clés --}}
                        <div class="col-sm-6">
                            <label class="text-muted small text-uppercase fw-bold d-block">Localisation</label>
                            <p class="fw-bold fs-5"><i class="bi bi-geo-alt text-success me-2"></i>{{ $alerte->salle->nom ?? 'Bâtiment Global' }}</p>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <label class="text-muted small text-uppercase fw-bold d-block">Date d'émission</label>
                            <p class="fw-bold fs-5">{{ $alerte->created_at->format('d/m/Y à H:i') }}</p>
                        </div>

                        <div class="col-12">
                            <hr class="my-2 opacity-10">
                        </div>

                        {{-- Contenu du message --}}
                        <div class="col-12">
                            <label class="text-muted small text-uppercase fw-bold d-block mb-2">Instructions transmises au personnel</label>
                            <div class="bg-light p-4 rounded-4 border-start border-4 border-success">
                                <p class="mb-0 fs-5 lh-base italic text-dark" style="white-space: pre-line;">
                                    "{{ $alerte->message }}"
                                </p>
                            </div>
                        </div>

                        {{-- Métadonnées --}}
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 border rounded-3">
                                <i class="bi bi-person-badge fs-3 me-3 text-secondary"></i>
                                <div>
                                    <small class="text-muted d-block">Émis par</small>
                                    <span class="fw-bold">{{ $alerte->user->name ?? 'Système FCPB' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 border rounded-3">
                                <i class="bi bi-shield-check fs-3 me-3 text-secondary"></i>
                                <div>
                                    <small class="text-muted d-block">Priorité du message</small>
                                    <span class="fw-bold text-uppercase">{{ $alerte->priorite }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 d-flex gap-2">
                        <a href="{{ route('alertes.index') }}" class="btn btn-outline-secondary px-4 rounded-pill fw-bold">
                            <i class="bi bi-arrow-left me-2"></i>Retour au journal
                        </a>
                        
                        @if(!$alerte->est_resolue)
                            <a href="{{ route('alertes.edit', $alerte->id) }}" class="btn btn-warning px-4 rounded-pill fw-bold text-dark">
                                <i class="bi bi-pencil me-2"></i>Modifier l'alerte
                            </a>
                        @endif
                        
                        <button onclick="window.print()" class="btn btn-light px-4 rounded-pill fw-bold ms-auto">
                            <i class="bi bi-printer me-2"></i>Imprimer la fiche
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .btn, .sidebar, .navbar { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .bg-success, .bg-danger { -webkit-print-color-adjust: exact; }
    }
</style>
@endsection