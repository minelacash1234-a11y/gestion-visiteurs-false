@extends('layouts.principal')

@section('title', 'Profil Visiteur - ' . $visiteur->prenom . ' ' . $visiteur->nom)

@section('contenu')
<div class="container-fluid py-4" style="background: #f4f7fa; min-height: 100vh;">
    
    {{-- CSS PERSONNALISÉ POUR COHÉRENCE FCPB --}}
    <style>
        :root {
            --fcpb-green: #2d8a42;
            --fcpb-dark: #246d34;
        }
        .btn-fcpb { background-color: var(--fcpb-green) !important; border-color: var(--fcpb-green) !important; color: white !important; }
        .btn-fcpb:hover { background-color: var(--fcpb-dark) !important; color: white !important; }
        .text-fcpb { color: var(--fcpb-green) !important; }
        .bg-fcpb-subtle { background-color: rgba(45, 138, 66, 0.1) !important; }
        .card { transition: all 0.3s ease; border: none !important; }
        .card:hover { transform: translateY(-2px); }
    </style>

    {{-- ENTÊTE : BOUTON RETOUR, TITRE ET ACTIONS --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('visiteurs.index') }}" class="btn btn-white bg-white rounded-circle me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border: 1px solid #dee2e6;">
            <i class="bi bi-arrow-left fs-5 text-dark"></i>
        </a>
        
        <div>
            <h4 class="fw-bold mb-0 text-dark">Détails du Visiteur</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('visiteurs.index') }}" class="text-decoration-none text-muted">Répertoire</a></li>
                    <li class="breadcrumb-item active text-fcpb fw-bold" aria-current="page">{{ $visiteur->nom_complet ?? $visiteur->prenom . ' ' . $visiteur->nom }}</li>
                </ol>
            </nav>
        </div>
        
        <div class="ms-auto d-flex gap-2">
            {{-- BOUTON MODIFIER - COULEUR FCPB --}}
            <a href="{{ route('visiteurs.edit', $visiteur->id) }}" class="btn btn-fcpb rounded-pill px-4 shadow-sm fw-bold">
                <i class="bi bi-pencil-square me-2"></i>Modifier le profil
            </a>
            
            <button type="button" class="btn btn-outline-danger rounded-pill px-4 shadow-sm fw-bold bg-white" onclick="confirmerSuppression()">
                <i class="bi bi-trash me-2"></i>Supprimer
            </button>

            <form id="delete-form" action="{{ route('visiteurs.destroy', $visiteur->id) }}" method="POST" class="d-none">
                @csrf 
                @method('DELETE')
            </form>
        </div>
    </div>

    {{-- SECTION STATISTIQUES RAPIDES --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-fcpb-subtle p-3 me-3">
                        <i class="bi bi-people-fill text-fcpb fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Total Visites</h6>
                        <span class="fw-bold fs-5">{{ $visiteur->visites->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                        <i class="bi bi-calendar-check text-info fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Dernier Passage</h6>
                        <span class="fw-bold small">{{ $visiteur->visites->sortByDesc('heure_entree')->first() ? $visiteur->visites->sortByDesc('heure_entree')->first()->heure_entree->format('d/m/Y') : 'Néant' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                        <i class="bi bi-shield-check text-success fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Type de Profil</h6>
                        <span class="fw-bold text-uppercase small text-success">{{ $visiteur->type ?? 'EXTERNE' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-dark bg-opacity-10 p-3 me-3">
                        <i class="bi bi-qr-code-scan text-dark fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Badge Actuel</h6>
                        @php 
                            $visiteEnCours = $visiteur->visites->where('statut', 'en_cours')->first(); 
                        @endphp
                        <span class="fw-bold {{ $visiteEnCours ? 'text-danger' : 'text-muted' }}">
                            {{ $visiteEnCours->numero_badge ?? 'Aucun' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- COLONNE GAUCHE : CARTE D'IDENTITÉ --}}
        <div class="col-md-4">
            <div class="card shadow-sm rounded-4 overflow-hidden bg-white h-100 border-top border-4 border-fcpb">
                <div class="card-body p-4 text-center">
                    <div class="position-relative d-inline-block mb-3">
                        @php
                            $avatarUrl = $visiteur->photo ? asset('storage/' . $visiteur->photo) : 'https://ui-avatars.com/api/?name='.urlencode($visiteur->prenom.' '.$visiteur->nom).'&background=2d8a42&color=fff';
                        @endphp
                        <img src="{{ $avatarUrl }}" class="rounded-circle border border-4 border-white shadow-sm" width="130" height="130" style="object-fit: cover;">
                        
                        <span class="position-absolute bottom-0 end-0 rounded-circle border border-3 border-white shadow-sm d-flex align-items-center justify-content-center" 
                              style="width: 40px; height: 40px; background-color: {{ $visiteur->sexe == 'M' ? '#0d6efd' : '#e83e8c' }}; transform: translate(-10%, -10%);">
                            <i class="bi {{ $visiteur->sexe == 'M' ? 'bi-gender-male' : 'bi-gender-female' }} text-white fs-6"></i>
                        </span>
                    </div>

                    <h4 class="fw-bold mb-1 text-dark">{{ $visiteur->prenom }} {{ $visiteur->nom }}</h4>
                    <div class="badge {{ $visiteur->statut === 'actif' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill px-3 py-2 mb-3 small">
                         <i class="bi {{ $visiteur->statut === 'actif' ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }} me-1"></i>
                         {{ $visiteur->statut === 'actif' ? 'ACCÈS AUTORISÉ' : 'ACCÈS REFUSÉ' }}
                    </div>
                    <p class="text-muted text-uppercase small fw-bold mb-0"><i class="bi bi-building me-1"></i>{{ $visiteur->entreprise ?? 'Indépendant' }}</p>
                    
                    <hr class="my-4 opacity-25">

                    <div class="text-start">
                        <div class="d-flex mb-3">
                            <div class="bg-light rounded p-2 me-3"><i class="bi bi-card-heading text-fcpb"></i></div>
                            <div>
                                <label class="text-muted x-small d-block text-uppercase fw-bold">Pièce d'identité</label>
                                <span class="fw-bold small text-dark">{{ strtoupper($visiteur->type_piece) }} : {{ $visiteur->numero_piece }}</span>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="bg-light rounded p-2 me-3"><i class="bi bi-telephone text-fcpb"></i></div>
                            <div>
                                <label class="text-muted x-small d-block text-uppercase fw-bold">Contact Téléphonique</label>
                                <span class="fw-bold small text-dark">{{ $visiteur->telephone }}</span>
                            </div>
                        </div>

                        <div class="mt-4 pt-2">
                            <h6 class="text-muted x-small fw-bold text-uppercase mb-2">Signature numérique</h6>
                            <div class="border rounded bg-light p-2 d-flex align-items-center justify-content-center" style="min-height: 100px; border-style: dashed !important; border-color: #dee2e6 !important;">
                                @if($visiteur->signature)
                                    <img src="{{ asset('storage/' . $visiteur->signature) }}" class="img-fluid" style="max-height: 70px; mix-blend-mode: multiply;">
                                @else
                                    <span class="text-muted small italic"><i class="bi bi-pen me-1"></i>Non renseignée</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- COLONNE DROITE : HISTORIQUE --}}
        <div class="col-md-8">
            <div class="card shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0">Historique des Visites</h5>
                        <small class="text-muted">Liste chronologique des passages à la FCPB</small>
                    </div>
                    <span class="badge bg-fcpb-subtle text-fcpb border-fcpb rounded-pill px-3">{{ $visiteur->visites->count() }} passages au total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3">Date & Réf.</th>
                                <th>Agent visité</th>
                                <th>Motif de visite</th>
                                <th>Heures (E/S)</th>
                                <th>Durée</th>
                                <th class="text-center">Badge</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($visiteur->visites->sortByDesc('heure_entree') as $visite)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $visite->heure_entree->format('d/m/Y') }}</div>
                                    <code class="x-small text-fcpb fw-bold">{{ $visite->code_visite }}</code>
                                </td>
                                <td>
                                    <div class="fw-bold small text-dark">{{ $visite->agent_visite }}</div>
                                    <div class="x-small text-muted">{{ $visite->service_visite }}</div>
                                </td>
                                <td><span class="small text-muted" title="{{ $visite->motif }}">{{ Str::limit($visite->motif, 30) }}</span></td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-success small fw-bold">
                                            <i class="bi bi-arrow-right-short"></i>{{ $visite->heure_entree->format('H:i') }}
                                        </span>
                                        @if($visite->heure_sortie)
                                            <span class="text-danger small fw-bold">
                                                <i class="bi bi-arrow-left-short"></i>{{ $visite->heure_sortie->format('H:i') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark mt-1 x-small" style="width: fit-content;">EN COURS</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="fw-bold text-dark small">
                                    {{ $visite->heure_sortie ? $visite->heure_entree->diffForHumans($visite->heure_sortie, true) : '--' }}
                                </td>
                                <td class="text-center">
                                    @if($visite->numero_badge)
                                        <span class="badge bg-dark rounded-pill shadow-sm px-2">
                                            {{ $visite->numero_badge }}
                                        </span>
                                    @else
                                        <span class="text-muted opacity-50 small">--</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="bi bi-journal-x fs-1 opacity-25 d-block mb-3 text-fcpb"></i>
                                        <p class="text-muted fw-bold">Aucun passage enregistré pour ce visiteur.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPTS DE CONFIRMATION --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmerSuppression() {
        Swal.fire({
            title: 'Supprimer ce visiteur ?',
            text: "Cette action supprimera également tout son historique de visites.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form').submit();
            }
        });
    }
</script>

<style>
    .x-small { font-size: 0.75rem; }
</style>
@endsection