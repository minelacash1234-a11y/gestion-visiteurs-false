@extends('layouts.principal')

@section('title', 'Journal d\'Audit')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. EN-TÊTE ET ACTIONS --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">🛡️ Journal d'Audit & Sécurité</h2>
            <p class="text-muted small mb-0">Traçabilité complète des actions effectuées sur la plateforme FCPB.</p>
        </div>
        <div class="d-flex gap-2">
            {{-- Utilisation de route() correcte pour l'export --}}
            <a href="{{ route('admin.audit.export', request()->all()) }}" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Exporter PDF
            </a>
        </div>
    </div>

    {{-- 2. BARRE DE FILTRAGE AVANCÉE --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body py-3">
            <form action="{{ route('admin.audit.index') }}" method="GET" class="row g-3 align-items-end">
                {{-- Filtre Utilisateur --}}
                <div class="col-md-3">
                    <label class="small fw-bold text-dark mb-1">Agent / Utilisateur</label>
                    <select name="user_id" class="form-select form-select-sm rounded-pill bg-light border-0" onchange="this.form.submit()">
                        <option value="">Tous les utilisateurs</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->nom }} {{ $user->prenom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filtre Action Dynamique --}}
                <div class="col-md-2">
                    <label class="small fw-bold text-dark mb-1">Événement</label>
                    <select name="event" class="form-select form-select-sm rounded-pill bg-light border-0" onchange="this.form.submit()">
                        <option value="">Toutes les actions</option>
                        @foreach($events as $event)
                            <option value="{{ $event }}" {{ request('event') == $event ? 'selected' : '' }}>
                                {{ strtoupper(str_replace('_', ' ', $event)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Recherche par mot-clé --}}
                <div class="col-md-3">
                    <label class="small fw-bold text-dark mb-1">Recherche (ID, IP, Détails...)</label>
                    <input type="text" name="search" class="form-control form-control-sm rounded-pill bg-light border-0" 
                           placeholder="Ex: GBBB ou 127.0.0.1" value="{{ request('search') }}">
                </div>

                {{-- Plage de dates --}}
                <div class="col-md-2">
                    <label class="small fw-bold text-dark mb-1">Depuis le</label>
                    <input type="date" name="date_debut" class="form-control form-control-sm rounded-pill bg-light border-0" value="{{ request('date_debut') }}">
                </div>

                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark btn-sm rounded-pill flex-grow-1">Filtrer</button>
                        <a href="{{ route('admin.audit.index') }}" class="btn btn-light btn-sm rounded-pill border shadow-sm" title="Réinitialiser">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 3. TABLEAU DES LOGS --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-dark">
                    <tr class="small text-uppercase">
                        <th class="ps-4 py-3 text-white">Date & Heure</th>
                        <th class="text-white">Utilisateur</th>
                        <th class="text-white text-center">Action</th>
                        <th class="text-white">Opération & Cible</th>
                        <th class="text-white">Adresse IP</th>
                        <th class="text-end pe-4 text-white">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $log->created_at->format('d/m/Y') }}</div>
                            <div class="text-muted small">{{ $log->created_at->format('H:i:s') }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 32px; height: 32px; font-size: 0.7rem;">
                                    {{ substr($log->user->nom ?? 'S', 0, 1) }}{{ substr($log->user->prenom ?? '', 0, 1) }}
                                </div>
                                <div>
                                    <span class="fw-bold text-dark d-block mb-0" style="line-height: 1;">{{ $log->user_full_name }}</span>
                                    <small class="text-muted">ID: #{{ $log->user_id ?? 'SYSTÈME' }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            {!! $log->action_badge !!}
                        </td>
                        <td>
                            <div class="text-dark small fw-bold text-uppercase">{{ str_replace('_', ' ', $log->table_name ?? 'SYSTÈME') }}</div>
                            <div class="text-muted small text-truncate" style="max-width: 300px;" title="{{ $log->details }}">
                                {{ $log->details_short }}
                            </div>
                        </td>
                        <td>
                            <code class="small text-primary fw-bold">{{ $log->ip_address }}</code>
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-outline-dark rounded-pill px-3 shadow-sm border-2" data-bs-toggle="modal" data-bs-target="#modalLog{{ $log->id }}">
                                <i class="bi bi-search me-1"></i> Inspecter
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bi bi-shield-exclamation d-block mb-2 fs-1 text-light"></i>
                                <p class="mb-0">Aucun enregistrement ne correspond à vos critères de recherche.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $logs->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

{{-- 4. MODALES DE DÉTAILS --}}
@foreach($logs as $log)
<div class="modal fade" id="modalLog{{ $log->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold text-dark"><i class="bi bi-fingerprint me-2 text-primary"></i>Audit Log #{{ $log->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border-start border-primary border-4">
                            <label class="small text-muted d-block text-uppercase fw-bold">Agent Responsable</label>
                            <span class="text-dark fw-bold">{{ $log->user_full_name }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border-start border-info border-4">
                            <label class="small text-muted d-block text-uppercase fw-bold">Horodatage</label>
                            <span class="text-dark fw-bold">{{ $log->created_at->format('d/m/Y à H:i:s') }}</span>
                        </div>
                    </div>
                </div>

                @if($log->old_values || $log->new_values)
                <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Différentiel des données</h6>
                <div class="table-responsive rounded-3 border">
                    <table class="table table-sm mb-0 small">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3">Attribut</th>
                                <th class="text-danger">Ancienne Valeur</th>
                                <th class="text-success">Nouvelle Valeur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $old = is_array($log->old_values) ? $log->old_values : (json_decode($log->old_values, true) ?? []);
                                $new = is_array($log->new_values) ? $log->new_values : (json_decode($log->new_values, true) ?? []);
                                $keys = array_unique(array_merge(array_keys($old), array_keys($new)));
                            @endphp
                            @foreach($keys as $key)
                                @if(!in_array($key, ['created_at', 'updated_at', 'password', 'remember_token']))
                                    @php
                                        $oV = $old[$key] ?? '—';
                                        $nV = $new[$key] ?? '—';
                                        $diff = ($oV != $nV);
                                    @endphp
                                    <tr class="{{ $diff ? 'bg-warning-subtle' : '' }}">
                                        <td class="ps-3 fw-bold text-muted">{{ strtoupper($key) }}</td>
                                        <td class="text-muted">{{ is_array($oV) ? json_encode($oV) : $oV }}</td>
                                        <td class="fw-bold {{ $diff ? 'text-primary' : '' }}">{{ is_array($nV) ? json_encode($nV) : $nV }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-secondary border-0 rounded-3">
                    <h6 class="alert-heading fw-bold small text-uppercase">Détails de l'action</h6>
                    <p class="mb-0 small text-dark">{{ $log->details }}</p>
                </div>
                @endif
                
                <div class="mt-4 p-3 bg-dark text-light rounded-3 small">
                    <div class="row">
                        <div class="col-md-4"><strong>Adresse IP :</strong> {{ $log->ip_address }}</div>
                        <div class="col-md-8"><strong>Appareil :</strong> {{ Str::limit($log->user_agent, 80) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<style>
    .bg-dark { background-color: #0d1117 !important; }
    .table-hover tbody tr:hover { background-color: #f8f9fa !important; }
    .bg-warning-subtle { background-color: rgba(255, 193, 7, 0.1) !important; }
    .form-control:focus, .form-select:focus { box-shadow: none; border: 1px solid #198754; }
</style>
@endsection