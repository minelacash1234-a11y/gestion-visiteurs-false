@extends('layouts.principal')

@section('title', 'Gestion des Services')

@section('contenu')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">🏢 Liste des Services</h5>
                        <p class="text-muted small mb-0">Gérez les départements et leurs responsables</p>
                    </div>
                    {{-- Bouton modifié en vert FCPB --}}
                    <a href="{{ route('services.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="bi bi-plus-lg me-2"></i>Nouveau Service
                    </a>
                </div>
                <div class="card-body">
                    {{-- Barre de recherche rapide --}}
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3">
                                <i class="bi bi-search text-success"></i>
                            </span>
                            <input type="text" id="tableSearch" class="form-control border-start-0 rounded-end-pill ps-2" placeholder="Rechercher un service, une direction ou un responsable...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="servicesTable">
                            <thead class="table-light">
                                <tr class="text-uppercase text-secondary x-small fw-bolder">
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Service</th>
                                    <th>Direction / Entité</th>
                                    <th>Responsable (Chef)</th>
                                    <th>Localisation</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($services as $service)
                                <tr>
                                    <td class="text-center fw-bold text-muted">
                                        {{-- Numérotation à partir de 1 --}}
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $service->nom }}</div>
                                    </td>
                                    <td>
                                        {{-- Texte Direction passé en vert --}}
                                        <div class="small fw-bold text-success">{{ optional($service->direction)->nom }}</div>
                                        <div class="x-small text-muted text-uppercase">{{ optional($service->direction->entite ?? null)->nom }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold small">{{ $service->agent->nom_complet ?? 'Non défini' }}</div>
                                        <div class="text-muted x-small">
                                            <i class="bi bi-envelope me-1 text-success"></i>{{ $service->agent->email ?? 'Pas d\'email' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            @if($service->agent && $service->agent->salle)
                                                <span class="badge bg-light text-dark border-start border-success border-3 text-start py-2">
                                                    <i class="bi bi-layers text-success me-2"></i>
                                                    <small class="text-muted">ÉTAGE :</small> {{ $service->agent->salle->etage == 0 ? 'RDC' : $service->agent->salle->etage . 'e' }}
                                                </span>
                                                <span class="badge bg-light text-dark border-start border-success border-3 text-start py-2">
                                                    <i class="bi bi-door-open text-success me-2"></i>
                                                    <small class="text-muted">BUREAU :</small> {{ $service->agent->salle->nom }}
                                                </span>
                                            @else
                                                <span class="text-muted x-small italic">Localisation non définie</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white border">
                                            <a href="{{ route('services.edit', $service->id) }}" class="btn btn-white btn-sm px-3" title="Modifier">
                                                <i class="bi bi-pencil-square text-success"></i>
                                            </a>
                                            <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce service ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-white btn-sm px-3 border-start" title="Supprimer">
                                                    <i class="bi bi-trash text-danger"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox display-1 opacity-25 text-success"></i>
                                        <p class="mt-3">Aucun service enregistré pour le moment.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                {{-- Footer avec rappel des horaires --}}
                <div class="card-footer bg-white border-0 py-3">
                    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-0" style="background-color: rgba(45, 138, 66, 0.1); color: #2d8a42;">
                        <i class="bi bi-clock-history me-2"></i>
                        <strong>Note :</strong> Les rendez-vous sont impossibles entre <strong>12h30 et 13h30</strong> et après <strong>16h00</strong> car personne n'est au travail.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .x-small { font-size: 0.75rem; }
    .btn-success { background-color: #2d8a42 !important; border-color: #2d8a42 !important; }
    .text-success { color: #2d8a42 !important; }
    .border-success { border-color: #2d8a42 !important; }
    .btn-white { background: white; border: none; }
    .btn-white:hover { background: #f8f9fa; }
    #tableSearch:focus { border-color: #2d8a42; box-shadow: 0 0 0 0.25rem rgba(45, 138, 66, 0.25); }
    .table-hover tbody tr:hover { background-color: rgba(45, 138, 66, 0.05); }
</style>

@push('scripts')
<script>
    document.getElementById('tableSearch').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('#servicesTable tbody tr');
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
        });
    });
</script>
@endpush
@endsection