@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. INDICATEURS DE PERFORMANCE --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 border-start border-primary border-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary-soft p-3 rounded-3 text-primary">
                        <i class="bi bi-calendar-event fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-dark fw-bold mb-0 small">{{ request('date') ? 'RDV du '. \Carbon\Carbon::parse(request('date'))->format('d/m') : 'Total RDV' }}</h6>
                        <h4 class="fw-black mb-0 text-primary">{{ $stats['total'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 border-start border-success border-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success-soft p-3 rounded-3 text-success">
                        <i class="bi bi-person-check fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-dark fw-bold mb-0 small">Confirmés</h6>
                        <h4 class="fw-black mb-0 text-success">{{ $stats['confirmes'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 border-start border-warning border-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning-soft p-3 rounded-3 text-warning">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-dark fw-bold mb-0 small">En attente</h6>
                        <h4 class="fw-black mb-0 text-warning">{{ $stats['en_attente'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100 h-100 rounded-4 shadow py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalCreateRDV">
                <i class="bi bi-plus-lg me-2"></i>Nouveau RDV
            </button>
        </div>
    </div>

    {{-- 2. BARRE DE FILTRES --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body py-3">
            <form action="{{ route('rendez_vous.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group border rounded-3 overflow-hidden">
                        <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-0 bg-white text-dark fw-medium" placeholder="Visiteur, hôte ou objet..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date" class="form-control bg-white text-dark fw-medium border-secondary-subtle" value="{{ request('date') }}">
                </div>
                <div class="col-md-3">
                    <select name="statut" class="form-select bg-white text-dark fw-medium border-secondary-subtle">
                        <option value="">Tous les statuts</option>
                        @foreach(['en_attente' => 'En attente', 'confirme' => 'Confirmé', 'reprogramme' => 'Reprogrammé', 'en_cours' => 'En cours', 'refuse' => 'Refusé', 'termine' => 'Terminé'] as $key => $label)
                            <option value="{{ $key }}" {{ request('statut') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100 rounded-3 fw-bold">Filtrer</button>
                    <a href="{{ route('rendez_vous.index') }}" class="btn btn-outline-secondary w-100 rounded-3 fw-bold">Effacer</a>
                </div>
            </form>
        </div>
    </div>

    {{-- 3. TABLEAU DES RDV --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-dark small fw-black">1. #</th>
                        <th class="py-3 text-dark small fw-black">PLANIFICATION</th>
                        <th class="py-3 text-dark small fw-black">VISITEUR</th>
                        <th class="py-3 text-dark small fw-black">HÔTE & OBJET</th>
                        <th class="py-3 text-dark small fw-black">LOCALISATION</th>
                        <th class="py-3 text-dark small fw-black">STATUT</th>
                        <th class="text-end pe-4 py-3 text-dark small fw-black">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rendezVous as $index => $rdv)
                    <tr>
                        <td class="ps-4 fw-bold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold text-dark fs-6">{{ $rdv->date_rendez_vous ? \Carbon\Carbon::parse($rdv->date_rendez_vous)->translatedFormat('d F Y') : 'N/A' }}</div>
                            <div class="mt-1">
                                <span class="badge bg-white text-black border border-dark px-2 py-1 shadow-sm" style="font-size: 0.85rem;">
                                    <i class="bi bi-clock-fill me-1 text-primary"></i>
                                    <span class="fw-black">{{ substr($rdv->heure_debut, 0, 5) }}</span>
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 40px; height: 40px; min-width: 40px;">
                                    {{ strtoupper(substr($rdv->visiteur->nom ?? 'V', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-black mb-0" style="font-size: 0.95rem;">
                                        {{ $rdv->visiteur->prenom ?? '' }} <span class="text-uppercase">{{ $rdv->visiteur->nom ?? 'Inconnu' }}</span>
                                    </div>
                                    <div class="text-muted fw-medium small">
                                        <i class="bi bi-telephone me-1"></i>{{ $rdv->visiteur->telephone ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary mb-0">{{ $rdv->agent->name ?? $rdv->nom_hote ?? 'Agent FCPB' }}</div>
                            <div class="text-dark small text-truncate fw-medium" style="max-width: 180px;">
                                <i class="bi bi-chat-left-text me-1 text-muted"></i>{{ $rdv->objet ?? $rdv->objet_visite }}
                            </div>
                        </td>
                        <td>
                            <div class="text-black fw-black fs-6 mb-0">{{ $rdv->batiment ?? 'Siège FCPB' }}</div>
                            <div class="badge bg-light text-black border border-secondary-subtle px-2 py-1 fw-bold mt-1" style="font-size: 0.75rem;">
                                <i class="bi bi-geo-alt-fill me-1 text-danger"></i>
                                {{ strtoupper($rdv->destination ?? $rdv->salle_bureau ?? 'BUREAU') }}
                            </div>
                        </td>
                        <td>
                            @php
                                $statusClass = match(strtolower($rdv->statut)) {
                                    'confirme', 'valide' => 'bg-success text-white',
                                    'reprogramme' => 'bg-warning text-dark',
                                    'en_attente' => 'bg-secondary text-white',
                                    'refuse', 'annule' => 'bg-danger text-white',
                                    'en_cours' => 'bg-info text-white',
                                    'termine' => 'bg-dark text-white',
                                    default => 'bg-light text-dark'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} px-3 py-1 rounded-pill fw-bold shadow-sm" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                {{ strtoupper(str_replace('_', ' ', $rdv->statut)) }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-circle border shadow-sm no-caret" data-bs-toggle="dropdown" style="width: 35px; height: 35px;">
                                    <i class="bi bi-three-dots-vertical text-dark"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                    <li><a class="dropdown-item fw-bold py-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalDetails{{ $rdv->id }}"><i class="bi bi-eye me-2 text-info"></i>Détails complets</a></li>
                                    <li><a class="dropdown-item fw-bold py-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalEditRDV{{ $rdv->id }}"><i class="bi bi-pencil me-2 text-warning"></i>Modifier</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('rendez_vous.destroy', $rdv->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression définitive ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item fw-bold text-danger py-2"><i class="bi bi-trash me-2"></i>Supprimer</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 fw-bold text-muted fs-5">
                            <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary"></i>
                            Aucun rendez-vous trouvé.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(method_exists($rendezVous, 'hasPages') && $rendezVous->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $rendezVous->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

{{-- MODALS --}}
@include('rendez_vous.partials.modal_create')

@foreach($rendezVous as $rdv)
    {{-- MODAL DETAILS --}}
    <div class="modal fade" id="modalDetails{{ $rdv->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header {{ in_array(strtolower($rdv->statut), ['refuse', 'annule']) ? 'bg-danger' : (in_array(strtolower($rdv->statut), ['confirme', 'valide']) ? 'bg-success' : 'bg-primary') }} text-white p-4 rounded-top-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-clipboard-check fs-2 me-3"></i>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Dossier de Visite Complet</h5>
                            <small class="opacity-75">Référence : #FCPB-{{ $rdv->id }} | Créé le {{ $rdv->created_at->format('d/m/Y') }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4 bg-light">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <div class="card border-0 shadow-sm rounded-3 h-100 p-3">
                                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2"><i class="bi bi-person-badge me-2"></i>Le Visiteur</h6>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary text-white me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 50px; height: 50px; border-radius: 50%;">
                                        {{ strtoupper(substr($rdv->visiteur->nom ?? 'V', 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $rdv->visiteur->prenom ?? '' }} {{ strtoupper($rdv->visiteur->nom ?? '') }}</h6>
                                        <span class="text-muted small">{{ $rdv->visiteur->telephone ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-2"><strong>Pièce :</strong> {{ $rdv->visiteur->type_piece ?? 'CNIB' }}</li>
                                    <li class="mb-2"><strong>N° Pièce :</strong> {{ $rdv->visiteur->numero_piece ?? 'N/A' }}</li>
                                    <li><strong>Email :</strong> {{ $rdv->visiteur->email ?? 'Non renseigné' }}</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-7">
                            <div class="card border-0 shadow-sm rounded-3 h-100 p-3">
                                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2"><i class="bi bi-info-square me-2"></i>Détails Logistiques</h6>
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="text-muted small d-block">Date prévue</label>
                                        <span class="fw-bold text-dark">{{ $rdv->date_rendez_vous ? \Carbon\Carbon::parse($rdv->date_rendez_vous)->format('d/m/Y') : 'N/A' }}</span>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="text-muted small d-block">Heure</label>
                                        <span class="fw-bold text-dark">{{ substr($rdv->heure_debut, 0, 5) }}</span>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="text-muted small d-block">Lieu / Destination</label>
                                        <span class="fw-bold text-danger"><i class="bi bi-geo-alt-fill me-1"></i> {{ $rdv->destination ?? $rdv->salle_bureau ?? 'Siège' }}</span>
                                    </div>
                                    <div class="col-12">
                                        <label class="text-muted small d-block">Objet de la visite</label>
                                        <div class="p-2 bg-white border rounded small fw-medium mt-1">{{ $rdv->objet ?? $rdv->objet_visite }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden border-start border-4 {{ in_array(strtolower($rdv->statut), ['refuse', 'annule']) ? 'border-danger' : 'border-success' }}">
                                <div class="card-header bg-white py-2">
                                    <span class="fw-bold small text-uppercase"><i class="bi bi-shield-check me-2 text-success"></i>Avis et Traitement</span>
                                </div>
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <p class="mb-1 small"><strong>Responsable :</strong> <span class="text-muted">{{ $rdv->agent->name ?? 'Système FCPB' }}</span></p>
                                            <div class="bg-light p-3 rounded-3 border-0">
                                                {{-- Suppression des guillemets et icônes pour le commentaire --}}
                                                <span class="text-dark fw-medium">
                                                    @php
                                                        $commentaire = trim($rdv->motif_reprogrammation ?? ($rdv->motif ?? ($rdv->notes ?? ($rdv->objet ?? ''))));
                                                    @endphp
                                                    
                                                    {{ $commentaire !== '' ? $commentaire : 'RAS' }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <div class="display-8 fw-bold {{ in_array(strtolower($rdv->statut), ['refuse', 'annule']) ? 'text-danger' : 'text-success' }}" style="word-break: break-word; line-height: 1.2;">
                                                {{ strtoupper(str_replace('_', ' ', $rdv->statut)) }}
                                            </div>
                                            <small class="text-muted fw-bold">DÉCISION FINALE</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-white border-0 p-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Imprimer la fiche
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL MODIFIER --}}
    <div class="modal fade" id="modalEditRDV{{ $rdv->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-warning text-dark border-0 p-3">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Modifier le Rendez-vous</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('rendez_vous.update', $rdv->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body p-4">
                        {{-- RAPPEL DES HORAIRES (Contraintes demandées) --}}
                        <div class="alert alert-danger small py-2 mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> 
                            <strong>Rappel des Horaires :</strong> Fermé entre 12h30-13h30 | 16h00-08h00 | Week-ends.
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-black text-dark">Objet *</label>
                                <input type="text" name="objet" class="form-control rounded-3 border-secondary-subtle" value="{{ $rdv->objet ?? $rdv->objet_visite }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-black text-dark">Date *</label>
                                <input type="date" name="date_rendez_vous" class="form-control rounded-3 border-secondary-subtle" value="{{ $rdv->date_rendez_vous ? \Carbon\Carbon::parse($rdv->date_rendez_vous)->format('Y-m-d') : '' }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-black text-dark">Heure *</label>
                                <input type="time" name="heure_debut" class="form-control rounded-3 border-secondary-subtle" value="{{ substr($rdv->heure_debut, 0, 5) }}" required min="08:00" max="16:00">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-black text-dark">Priorité</label>
                                <select name="priorite" class="form-select rounded-3 border-secondary-subtle">
                                    <option value="Normale" {{ ($rdv->priorite ?? '') == 'Normale' ? 'selected' : '' }}>Normale</option>
                                    <option value="Urgente" {{ ($rdv->priorite ?? '') == 'Urgente' ? 'selected' : '' }}>Urgente</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-black text-dark">Motif du report / Notes</label>
                                <textarea name="notes" class="form-control rounded-3 border-secondary-subtle" rows="3" placeholder="RAS">{{ trim($rdv->motif_reprogrammation ?? ($rdv->motif ?? ($rdv->notes ?? ''))) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-dark shadow-sm">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<style>
    .bg-primary-soft { background-color: rgba(13, 110, 253, 0.12); }
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.12); }
    .bg-warning-soft { background-color: rgba(255, 193, 7, 0.12); }
    .fw-black { font-weight: 900 !important; }
    .no-caret::after { display: none; }
    .display-7 { font-size: 1.4rem; }
    
    @media print {
        body * { visibility: hidden; }
        .modal.show, .modal.show * { visibility: visible; }
        .modal.show { position: absolute; left: 0; top: 0; width: 100%; border: none !important; }
        .modal-footer, .btn-close, .dropdown, .btn-primary { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
    }
</style>
@endsection