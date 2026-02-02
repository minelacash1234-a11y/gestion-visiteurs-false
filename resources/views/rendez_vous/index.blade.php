@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. INDICATEURS DE PERFORMANCE --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary-soft p-3 rounded-3 text-primary">
                        <i class="bi bi-calendar-event fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted mb-0 small">RDV du Jour</h6>
                        <h4 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success-soft p-3 rounded-3 text-success">
                        <i class="bi bi-person-check fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted mb-0 small">Sur site / Honorés</h6>
                        <h4 class="fw-bold mb-0">{{ $stats['honores'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning-soft p-3 rounded-3 text-warning">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted mb-0 small">En attente</h6>
                        <h4 class="fw-bold mb-0">{{ $stats['en_attente'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100 h-100 rounded-4 shadow-sm py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalRDV">
                <i class="bi bi-plus-lg me-2"></i>Nouveau RDV
            </button>
        </div>
    </div>

    {{-- 2. BARRE DE FILTRES --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body py-3">
            <form action="{{ route('rendez_vous.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Chercher un visiteur..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date" class="form-control" value="{{ request('date', $date ?? date('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <select name="statut" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="confirme" {{ request('statut') == 'confirme' ? 'selected' : '' }}>Confirmé</option>
                        <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours (Sur site)</option>
                        <option value="refuse" {{ request('statut') == 'refuse' ? 'selected' : '' }}>Refusé</option>
                        <option value="termine" {{ request('statut') == 'termine' ? 'selected' : '' }}>Terminé</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100 rounded-3">Filtrer</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 3. LISTE DES RDV --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive" style="overflow: visible !important;">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">PLANIFICATION</th>
                        <th class="py-3 text-muted small fw-bold">VISITEUR</th>
                        <th class="py-3 text-muted small fw-bold">HÔTE & OBJET</th>
                        <th class="py-3 text-muted small fw-bold">LOCALISATION</th>
                        <th class="py-3 text-muted small fw-bold">STATUT</th>
                        <th class="text-end pe-4 py-3 text-muted small fw-bold">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rendezVous as $rdv)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">
                                {{-- Utilisation de l'accesseur du modèle pour plus de fiabilité --}}
                                {{ $rdv->date_formatee }}
                            </div>
                            <div class="d-flex align-items-center mt-1">
                                <span class="badge bg-light text-dark border me-2 small">
                                    <i class="bi bi-clock me-1 text-primary"></i>{{ substr($rdv->heure_debut, 0, 5) }}
                                </span>
                                @php
                                    $prioClass = match($rdv->priorite) {
                                        'Très urgente' => 'bg-danger',
                                        'Urgente' => 'bg-warning text-dark',
                                        default => 'bg-info text-white'
                                    };
                                @endphp
                                <span class="badge {{ $prioClass }} px-2" style="font-size: 0.7rem;">{{ strtoupper($rdv->priorite) }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3 bg-light text-primary rounded-circle d-flex align-items-center justify-content-center border" style="width: 38px; height: 38px; overflow: hidden;">
                                    @if($rdv->visiteur && $rdv->visiteur->photo)
                                        <img src="{{ asset('storage/'.$rdv->visiteur->photo) }}" class="w-100 h-100 object-fit-cover">
                                    @else
                                        <span class="fw-bold small">{{ strtoupper(substr($rdv->visiteur->nom ?? 'V', 0, 1)) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <div class="fw-bold text-dark small">{{ $rdv->visiteur->nom ?? 'Inconnu' }} {{ $rdv->visiteur->prenom ?? '' }}</div>
                                    <div class="text-muted x-small">{{ $rdv->visiteur->telephone ?? 'Pas de numéro' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary small">{{ $rdv->nom_hote }}</div>
                            <div class="text-muted text-truncate x-small" style="max-width: 180px;" title="{{ $rdv->objet }}">
                                {{ $rdv->objet }}
                            </div>
                        </td>
                        <td>
                            <div class="small text-dark fw-medium">{{ $rdv->batiment ?? 'N/A' }}</div>
                            <div class="text-muted x-small">{{ $rdv->salle_bureau ?? 'Accueil' }}</div>
                        </td>
                        <td>
                            @php
                                $statusMeta = match($rdv->statut) {
                                    'en_attente' => ['class' => 'bg-warning-soft text-warning', 'label' => 'En attente'],
                                    'confirme'   => ['class' => 'bg-success-soft text-success border border-success', 'label' => 'Confirmé'],
                                    'en_cours'   => ['class' => 'bg-primary-soft text-primary', 'label' => 'Sur site'],
                                    'refuse'     => ['class' => 'bg-danger-soft text-danger', 'label' => 'Refusé'],
                                    'termine'    => ['class' => 'bg-secondary-soft text-secondary', 'label' => 'Terminé'],
                                    'annule'     => ['class' => 'bg-light text-muted', 'label' => 'Annulé'],
                                    default      => ['class' => 'bg-light text-dark', 'label' => $rdv->statut]
                                };
                            @endphp
                            <span class="badge rounded-pill {{ $statusMeta['class'] }} px-3 py-2">
                                <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> {{ $statusMeta['label'] }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                @if($rdv->statut == 'confirme')
                                    <button type="button" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCheckin{{ $rdv->id }}">
                                        <i class="bi bi-box-arrow-in-right"></i> Entrée
                                    </button>
                                @endif

                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle border dropdown-toggle no-caret" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                        <li><a class="dropdown-item" href="{{ route('rendez_vous.show', $rdv->id) }}"><i class="bi bi-eye me-2 text-info"></i>Détails</a></li>
                                        
                                        @if($rdv->qr_code_path)
                                            <li><a class="dropdown-item" href="{{ route('rendez_vous.printBadge', $rdv->id) }}" target="_blank"><i class="bi bi-printer me-2 text-primary"></i>Imprimer Badge</a></li>
                                        @endif

                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('rendez_vous.destroy', $rdv->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce rendez-vous ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Supprimer</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-calendar-x fs-1 text-muted opacity-25"></i>
                            <p class="text-muted mt-2">Aucun rendez-vous trouvé.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($rendezVous->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $rendezVous->links() }}
            </div>
        @endif
    </div>
</div>

{{-- MODALS --}}
@include('rendez_vous.partials.modal_create')

@foreach($rendezVous as $rdv)
    @if($rdv->statut == 'confirme')
        <div class="modal fade" id="modalCheckin{{ $rdv->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow rounded-4">
                    <form action="{{ route('rendez_vous.checkin', $rdv->id) }}" method="POST">
                        @csrf
                        <div class="modal-body p-4 text-center">
                            <div class="bg-success-soft text-success rounded-circle d-inline-flex p-3 mb-3">
                                <i class="bi bi-shield-check fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Validation d'entrée</h5>
                            <p class="small text-muted">Numéro de badge pour <strong>{{ $rdv->visiteur->nom ?? 'le visiteur' }}</strong>.</p>
                            <input type="text" name="badge_numero" class="form-control text-center fw-bold fs-5 rounded-3 mb-3" placeholder="Ex: B-105" required>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success rounded-pill py-2">Confirmer l'entrée</button>
                                <button type="button" class="btn btn-light rounded-pill py-2" data-bs-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach

<style>
    .bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
    .bg-info-soft { background-color: rgba(13, 202, 240, 0.1); }
    .bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .bg-secondary-soft { background-color: rgba(108, 117, 125, 0.1); }
    
    .no-caret::after { display: none; }
    .x-small { font-size: 0.75rem; }
    .object-fit-cover { object-fit: cover; }
    .avatar-sm { flex-shrink: 0; }
</style>
@endsection