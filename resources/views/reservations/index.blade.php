@extends('layouts.principal')

@section('title', 'Planning des Salles')

@section('contenu')
<div class="container-fluid py-4">
    {{-- En-tête du Planning --}}
    <div class="card border-0 shadow-sm mb-4 rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold text-primary mb-1">
                        <i class="bi bi-calendar2-range-fill me-2"></i>Planning des Salles
                    </h4>
                    <p class="text-muted small mb-0">Historique et réservations à venir</p>
                </div>
                <div>
                    <a href="{{ route('reservations.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                        <i class="bi bi-plus-circle me-2"></i>Nouvelle Réservation
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Alertes de Succès --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Tableau Principal --}}
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary">
                    <tr class="text-uppercase small fw-bolder">
                        <th class="ps-4 py-3">1. Objet / Visiteur</th>
                        <th class="py-3">2. Salle / Type</th>
                        <th class="py-3">3. Date & Heure</th>
                        <th class="py-3">4. Demandeur</th>
                        <th class="py-3 text-center">5. Statut</th>
                        <th class="text-end pe-4 py-3">6. Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($reservations as $res)
                        <tr>
                            {{-- 1. Objet / Visiteur --}}
                            <td class="ps-4">
                                <div class="fw-bold text-dark text-uppercase">{{ $res->titre }}</div>
                                @if($res->description)
                                    <div class="text-muted x-small italic">{{ Str::limit($res->description, 35) }}</div>
                                @endif
                            </td>

                            {{-- 2. Salle / Type --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary-subtle text-primary rounded-3 p-2 me-2">
                                        <i class="bi bi-door-open-fill"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold small">{{ $res->salle->nom ?? 'N/A' }}</div>
                                        <div class="text-muted x-small">Étage: {{ ($res->salle && $res->salle->etage == 0) ? 'RDC' : ($res->salle->etage ?? '-') }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- 3. Date & Heure --}}
                            <td>
                                <div class="fw-bold small">
                                    <i class="bi bi-calendar3 me-1 text-secondary"></i>
                                    {{ $res->date_reservation->format('d/m/Y') }}
                                </div>
                                <div class="text-primary small fw-bold">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($res->heure_debut)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($res->heure_fin)->format('H:i') }}
                                </div>
                            </td>

                            {{-- 4. Demandeur --}}
                            <td>
                                <span class="badge bg-light text-dark border rounded-pill px-2 py-1 small">
                                    <i class="bi bi-person-circle me-1 text-primary"></i>
                                    {{ $res->user->name ?? 'Agent' }}
                                </span>
                            </td>

                            {{-- 5. Statut Dynamique --}}
                            <td class="text-center">
                                @if($res->est_en_cours)
                                    <span class="badge bg-warning text-dark rounded-pill px-3 shadow-sm pulse-animation">
                                        <i class="bi bi-record-fill me-1"></i>RÉSERVÉE
                                    </span>
                                @elseif($res->date_reservation->isPast())
                                    <span class="badge bg-secondary rounded-pill px-3">TERMINÉ</span>
                                @else
                                    <span class="badge bg-info text-dark rounded-pill px-3 shadow-sm">À VENIR</span>
                                @endif
                            </td>

                            {{-- 6. Actions --}}
                            <td class="text-end pe-4">
                                <form action="{{ route('reservations.destroy', $res->id) }}" method="POST" 
                                      onsubmit="return confirm('⚠️ Attention : Annuler définitivement cette réservation ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle shadow-sm" title="Supprimer">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-calendar-x display-1 text-light mb-3"></i>
                                    <p class="text-muted fs-5">Aucun rendez-vous dans le planning pour le moment.</p>
                                    <a href="{{ route('reservations.create') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                        Programmer une réunion
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        @if($reservations->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-center">
                    {{ $reservations->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .x-small { font-size: 0.72rem; }
    .bg-primary-subtle { background-color: #eef4ff; }
    .table thead th { letter-spacing: 0.03rem; border-bottom: none; font-size: 0.75rem; color: #6c757d; }
    .table tbody tr { transition: all 0.15s ease-in-out; }
    .table tbody tr:hover { background-color: #fcfdff; }
    .pulse-animation {
        animation: pulse 2s infinite;
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4);
    }
    @keyframes pulse {
        0% { transform: scale(0.95); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(255, 193, 7, 0); }
        100% { transform: scale(0.95); }
    }
</style>
@endsection