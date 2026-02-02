@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4" style="background: #f4f7fa; min-height: 100vh;">
    {{-- ENTÊTE : BOUTON RETOUR, TITRE ET ACTIONS --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('visiteurs.index') }}" class="btn btn-outline-secondary rounded-circle me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        
        <h4 class="fw-bold mb-0">Profil du Visiteur</h4>
        
        <div class="ms-auto d-flex gap-2">
            <a href="{{ route('visiteurs.edit', $visiteur->id) }}" class="btn btn-warning rounded-pill px-4 shadow-sm fw-bold text-white">
                <i class="bi bi-pencil me-2"></i>Modifier
            </a>
            
            <form action="{{ route('visiteurs.destroy', $visiteur->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce visiteur ?');">
                @csrf 
                @method('DELETE')
                <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm fw-bold">
                    <i class="bi bi-trash me-2"></i>Supprimer
                </button>
            </form>
        </div>
    </div>

    {{-- SECTION STATISTIQUES RAPIDES --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                        <i class="bi bi-person-walking text-primary fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Total Visites</h6>
                        <span class="fw-bold fs-5">{{ $visiteur->visites->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                        <i class="bi bi-clock-history text-info fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Dernier Passage</h6>
                        <span class="fw-bold small">{{ $visiteur->visites->last() ? $visiteur->visites->last()->heure_entree->format('d/m/Y') : 'Néant' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                        <i class="bi bi-shield-check text-success fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Catégorie</h6>
                        <span class="fw-bold text-uppercase small text-success">{{ $visiteur->type ?? 'Externe' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                        <i class="bi bi-qr-code text-warning fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Badge Actuel</h6>
                        @php 
                            $visiteEnCours = $visiteur->visites->where('statut', 'en_cours')->first(); 
                        @endphp
                        <span class="fw-bold {{ $visiteEnCours ? 'text-dark' : 'text-muted small' }}">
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
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white h-100">
                <div class="card-body p-4 text-center">
                    <div class="position-relative d-inline-block mb-3">
                        @if($visiteur->photo)
                            <img src="{{ asset('storage/' . $visiteur->photo) }}" class="rounded-circle border border-4 border-white shadow" width="150" height="150" style="object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center shadow mx-auto border" style="width: 150px; height: 150px; font-size: 3rem;">
                                <i class="bi bi-person"></i>
                            </div>
                        @endif
                        
                        <span class="position-absolute bottom-0 end-0 rounded-circle border border-3 border-white shadow-sm d-flex align-items-center justify-content-center" 
                              style="width: 45px; height: 45px; background-color: {{ $visiteur->sexe == 'M' ? '#0d6efd' : '#e83e8c' }}; transform: translate(-10%, -10%);">
                            <i class="bi {{ $visiteur->sexe == 'M' ? 'bi-gender-male' : 'bi-gender-female' }} text-white fs-5"></i>
                        </span>
                    </div>

                    <h3 class="fw-bold mb-1 text-dark">{{ $visiteur->prenom }} {{ $visiteur->nom }}</h3>
                    <div class="badge {{ $visiteur->statut === 'actif' ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-2 mb-3">
                         {{ $visiteur->statut === 'actif' ? 'VISITEUR AUTORISÉ' : 'ACCÈS REFUSÉ' }}
                    </div>
                    <p class="text-muted text-uppercase small fw-bold mb-0">{{ $visiteur->entreprise ?? 'Indépendant' }}</p>
                    
                    <hr class="my-4 opacity-50">

                    <div class="text-start">
                        <div class="row mb-3">
                            <div class="col-1"><i class="bi bi-gender-ambiguous text-primary"></i></div>
                            <div class="col-10 ps-3">
                                <label class="text-muted small d-block">Sexe</label>
                                <span class="fw-bold">{{ $visiteur->sexe == 'M' ? 'Masculin' : 'Féminin' }}</span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-1"><i class="bi bi-card-heading text-primary"></i></div>
                            <div class="col-10 ps-3">
                                <label class="text-muted small d-block">Identité</label>
                                <span class="fw-bold">{{ strtoupper($visiteur->type_piece) }} : {{ $visiteur->numero_piece }}</span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-1"><i class="bi bi-telephone text-primary"></i></div>
                            <div class="col-10 ps-3">
                                <label class="text-muted small d-block">Téléphone</label>
                                <span class="fw-bold">{{ $visiteur->telephone }}</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h6 class="text-muted small fw-bold text-uppercase mb-2">Signature</h6>
                            <div class="border rounded bg-light p-2 d-flex align-items-center justify-content-center" style="min-height: 100px; border-style: dashed !important;">
                                @if($visiteur->signature)
                                    <img src="{{ asset('storage/' . $visiteur->signature) }}" class="img-fluid" style="max-height: 80px;">
                                @else
                                    <span class="text-muted small italic">Aucune signature</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- COLONNE DROITE : HISTORIQUE --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Journal des Visites</h5>
                    <span class="badge bg-light text-dark border rounded-pill">{{ $visiteur->visites->count() }} passages</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4">Date & Code</th>
                                <th>Destination</th>
                                <th>Motif</th>
                                <th>Flux Temporel</th>
                                <th>Durée</th>
                                <th class="text-center">Badge</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($visiteur->visites->sortByDesc('heure_entree') as $visite)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $visite->heure_entree->format('d/m/Y') }}</div>
                                    <small class="text-primary fw-medium">{{ $visite->code_visite }}</small>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $visite->agent_visite }}</div>
                                    <small class="text-muted">{{ $visite->service_visite }}</small>
                                </td>
                                <td><span class="small text-muted">{{ Str::limit($visite->motif, 25) }}</span></td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-success small fw-bold">
                                            <i class="bi bi-box-arrow-in-right me-1"></i>{{ $visite->heure_entree->format('H:i') }}
                                        </span>
                                        @if($visite->heure_sortie)
                                            <span class="text-danger small fw-bold">
                                                <i class="bi bi-box-arrow-right me-1"></i>{{ $visite->heure_sortie->format('H:i') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark mt-1" style="font-size: 0.7rem; width: fit-content;">PRÉSENT</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="fw-bold text-primary">
                                    {{ $visite->duree_formatee }}
                                </td>
                                <td class="text-center">
                                    @if($visite->numero_badge)
                                        <span class="badge bg-dark rounded-pill shadow-sm px-2 py-1">
                                            N° {{ $visite->numero_badge }}
                                        </span>
                                    @else
                                        <span class="text-muted small">--</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-journal-x fs-1 opacity-25 d-block mb-3"></i>
                                    <p class="text-muted mb-0">Historique vierge pour ce profil.</p>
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

<style>
    .card { transition: transform 0.2s ease; }
    .table thead th { border-top: none; }
    .btn-warning:hover { color: white !important; }
</style>
@endsection