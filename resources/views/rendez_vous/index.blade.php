@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. INDICATEURS DE PERFORMANCE --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 border-start border-success border-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success-light p-3 rounded-3 text-success">
                        <i class="bi bi-calendar-event fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-dark fw-bold mb-0 small">{{ request('date') ? 'RDV du '. \Carbon\Carbon::parse(request('date'))->format('d/m') : 'Total RDV' }}</h6>
                        <h4 class="fw-black mb-0 text-success">{{ $stats['total'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100 border-start border-success border-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success-light p-3 rounded-3 text-success">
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
            <button class="btn btn-success w-100 h-100 rounded-4 shadow py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalCreateRDV">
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
                        <input type="text" name="search" class="form-control border-0 bg-white text-dark fw-medium" placeholder="Rechercher un visiteur..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date" class="form-control bg-white text-dark fw-medium border-secondary-subtle" value="{{ request('date') }}">
                </div>
                <div class="col-md-3">
                    <select name="statut" class="form-select bg-white text-dark fw-medium border-secondary-subtle">
                        <option value="">Tous les statuts</option>
                        @foreach(['en_attente' => 'En attente', 'confirme' => 'Confirmé', 'reprogramme' => 'Reprogrammé', 'refuse' => 'Refusé', 'termine' => 'Terminé'] as $key => $label)
                            <option value="{{ $key }}" {{ request('statut') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100 rounded-3 fw-bold">Filtrer</button>
                    <a href="{{ route('rendez_vous.index') }}" class="btn btn-outline-secondary w-100 rounded-3 fw-bold">Effacer</a>
                </div>
            </form>
        </div>
    </div>

    {{-- 3. TABLEAU DES RDV --}}
    <div class="card border-0 shadow-sm rounded-4" style="overflow: visible !important;">
        <div class="table-responsive" style="overflow: visible !important;">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-dark small fw-black">#</th>
                        <th class="py-3 text-dark small fw-black">PLANIFICATION</th>
                        <th class="py-3 text-dark small fw-black">VISITEUR</th>
                        <th class="py-3 text-dark small fw-black">AGENT & OBJET</th>
                        <th class="py-3 text-dark small fw-black">STATUT</th>
                        <th class="py-3 text-dark small fw-black text-center">DÉCISION</th>
                        <th class="text-end pe-4 py-3 text-dark small fw-black">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rendezVous as $index => $rdv)
                    <tr id="rdv-row-{{ $rdv->id }}">
                        {{-- CORRECTION : Numérotation chronologique inversée (Dernier créé = Numéro le plus élevé) --}}
                        <td class="ps-4 fw-bold text-muted">
                            {{ ($rendezVous->total() - ($rendezVous->currentPage() - 1) * $rendezVous->perPage()) - $index }}
                        </td>
                        <td>
                            <div class="fw-bold text-dark fs-6">{{ $rdv->date_rdv ? \Carbon\Carbon::parse($rdv->date_rdv)->translatedFormat('d F Y') : 'N/A' }}</div>
                            <div class="mt-1">
                                <span class="badge bg-white text-black border border-success px-2 py-1 shadow-sm" style="font-size: 0.85rem;">
                                    <i class="bi bi-clock-fill me-1 text-success"></i>
                                    <span class="fw-black">{{ substr($rdv->heure_debut, 0, 5) }}</span>
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3 bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 40px; height: 40px; min-width: 40px;">
                                    {{ strtoupper(substr($rdv->visiteur->nom ?? 'V', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-black mb-0" style="font-size: 0.95rem;">
                                        {{ $rdv->visiteur->prenom ?? '' }} <span class="text-uppercase">{{ $rdv->visiteur->nom ?? 'Inconnu' }}</span>
                                    </div>
                                    <div class="text-muted fw-medium small">
                                        <i class="bi bi-telephone me-1 text-success"></i>{{ $rdv->visiteur->telephone ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-success mb-0">{{ $rdv->agent->nom_complet ?? $rdv->nom_hote ?? 'Agent FCPB' }}</div>
                            <div class="text-dark small text-truncate fw-medium" style="max-width: 150px;">
                                {{ $rdv->objet }}
                            </div>
                        </td>
                        <td>
                            @php
                                $statusClass = match(strtolower($rdv->statut)) {
                                    'confirme', 'valide' => 'bg-success text-white',
                                    'en_attente' => 'bg-warning text-dark',
                                    'reprogramme' => 'bg-primary text-white',
                                    'refuse', 'annule' => 'bg-danger text-white',
                                    'termine' => 'bg-dark text-white',
                                    default => 'bg-light text-dark'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} px-3 py-1 rounded-pill fw-bold shadow-sm statut-badge" style="font-size: 0.7rem;">
                                {{ strtoupper(str_replace('_', ' ', $rdv->statut)) }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if(in_array(strtolower($rdv->statut), ['refuse', 'reprogramme', 'confirme']))
                                <button class="btn btn-outline-success btn-sm rounded-pill fw-bold px-3 shadow-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalDetails{{ $rdv->id }}">
                                    <i class="bi bi-eye me-1"></i> Voir Décision
                                </button>
                            @else
                                <span class="text-muted small italic">Aucun motif...</span>
                            @endif
                        </td>

                        <td class="text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-circle border shadow-sm no-caret" data-bs-toggle="dropdown" style="width: 35px; height: 35px;">
                                    <i class="bi bi-three-dots-vertical text-dark"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                    <li><a class="dropdown-item fw-bold py-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalDetails{{ $rdv->id }}"><i class="bi bi-info-circle me-2 text-success"></i>Détails</a></li>
                                    <li><a class="dropdown-item fw-bold py-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalEditRDV{{ $rdv->id }}"><i class="bi bi-pencil me-2 text-warning"></i>Modifier</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('rendez_vous.destroy', $rdv->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item fw-bold text-danger py-2"><i class="bi bi-trash me-2"></i>Supprimer</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>

                    {{-- Modal Détails --}}
                    <div class="modal fade" id="modalDetails{{ $rdv->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                <div class="modal-header bg-success text-white p-4">
                                    <h5 class="modal-title fw-bold">Dossier de Décision #{{ $rdv->id }}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4 bg-light text-dark">
                                    <div class="row mb-4 border-bottom pb-3">
                                        <div class="col-md-6">
                                            <small class="text-muted text-uppercase d-block">Visiteur</small>
                                            <span class="fw-bold text-dark fs-5">{{ $rdv->visiteur->prenom ?? '' }} {{ strtoupper($rdv->visiteur->nom ?? 'Inconnu') }}</span>
                                            <div class="text-muted small">{{ $rdv->visiteur->societe ?? 'Individuel' }}</div>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <small class="text-muted text-uppercase d-block">Date du RDV</small>
                                            <span class="fw-bold">{{ \Carbon\Carbon::parse($rdv->date_rdv)->format('d/m/Y') }}</span>
                                            <div class="text-success small fw-bold">{{ substr($rdv->heure_debut, 0, 5) }}</div>
                                        </div>
                                    </div>

                                    <div class="p-4 bg-white rounded-3 shadow-sm border-start border-success border-5">
                                        <h6 class="text-success fw-bold mb-3 text-uppercase small"><i class="bi bi-chat-left-text-fill me-2"></i>Commentaire de l'Agent FCPB</h6>
                                        <div class="mt-2">
                                            <small class="text-muted d-block mb-1">MOTIF DE LA DÉCISION :</small>
                                            <div class="p-4 bg-light rounded border text-center">
                                                <h2 class="mb-0 fw-black text-uppercase" style="letter-spacing: 1px; color: #008751;">
                                                    {{ $rdv->reponse_agent ?? ($rdv->motif ?? ($rdv->motif_statut ?? 'AUCUN MOTIF SAISI')) }}
                                                </h2>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">Agent responsable :</small>
                                            <span class="fw-bold d-block text-dark">{{ $rdv->agent->nom_complet ?? $rdv->nom_hote ?? 'Agent FCPB' }}</span>
                                        </div>
                                        <div class="badge bg-success px-3 py-2 shadow-sm">
                                            STATUT : {{ strtoupper($rdv->statut) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-white border-0">
                                    <button type="button" class="btn btn-dark rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Fermer</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Modal Modifier --}}
                    <div class="modal fade" id="modalEditRDV{{ $rdv->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg rounded-4">
                                <div class="modal-header bg-success text-white border-0">
                                    <h5 class="modal-title fw-bold text-white">Mise à jour du Rendez-vous</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('rendez_vous.update', $rdv->id) }}" method="POST" class="formEditRDV">
                                    @csrf @method('PUT')
                                    <div class="modal-body p-4 text-dark">
                                        <div class="alert alert-light border border-success small mb-3">
                                            <i class="bi bi-info-circle-fill text-success me-2"></i> Respectez les horaires (08h-16h, hors pause 12h30-13h30).
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Date de la visite *</label>
                                            <input type="date" name="date_rdv" class="form-control date-input text-dark fw-bold" value="{{ $rdv->date_rdv }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Heure de début *</label>
                                            <input type="time" name="heure_debut" class="form-control time-input text-dark fw-bold" value="{{ substr($rdv->heure_debut, 0, 5) }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Objet du rendez-vous</label>
                                            <textarea name="objet" class="form-control text-dark" rows="3" required>{{ $rdv->objet }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow">Enregistrer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr><td colspan="7" class="text-center py-5 fw-bold text-muted">Aucun rendez-vous enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-4">
        {{ $rendezVous->links() }}
    </div>
</div>

@include('rendez_vous.partials.modal_create')

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editForms = document.querySelectorAll('.formEditRDV');
    editForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const dateValue = form.querySelector('.date-input').value;
            const timeValue = form.querySelector('.time-input').value;
            const dateObj = new Date(dateValue);
            const day = dateObj.getDay(); 

            // Samedi (6) et Dimanche (0)
            if (day === 0 || day === 6) {
                e.preventDefault();
                alert("🚫 Les bureaux sont fermés le samedi et le dimanche.");
                return;
            }
            // Pause déjeuner (12h30 - 13h30)
            if (timeValue >= "12:30" && timeValue < "13:30") {
                e.preventDefault();
                alert("🍱 Pause Déjeuner : Veuillez choisir un horaire avant 12h30 ou après 13h30.");
                return;
            }
            // Heures de travail (08h00 - 16h00)
            if (timeValue < "08:00" || timeValue >= "16:00") {
                e.preventDefault();
                alert("⏰ Horaires FCPB : Entre 08h00 et 16h00 uniquement.");
                return;
            }
        });
    });
});
</script>

<style>
    .bg-success-light { background-color: rgba(0, 135, 81, 0.1); }
    .bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
    .fw-black { font-weight: 900; }
    .no-caret::after { display: none !important; }
    .table-responsive { overflow: visible !important; min-height: 450px; }
    .btn-success { background-color: #008751 !important; border-color: #008751 !important; color: white !important; }
    .btn-success:hover { background-color: #006b40 !important; }
    .italic { font-style: italic; }
    .text-dark { color: #2d3436 !important; }
    .badge { letter-spacing: 0.5px; }
    .border-success { border-color: #008751 !important; }
    .text-success { color: #008751 !important; }
    .btn-close-white { filter: invert(1) grayscale(100%) brightness(200%); }
</style>
@endsection