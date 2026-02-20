@extends('layouts.principal')

@section('title', 'Gestion des Salles')

@section('contenu')
<div class="container-fluid py-4">

    {{-- MESSAGES DE NOTIFICATION --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 alert-dismissible fade show animate__animated animate__shakeX" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 1. CARTES DE STATISTIQUES --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #084298, #0d6efd); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Total Salles</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-door-closed fs-2 opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #0f5132, #198754); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Salles Libres</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['libres'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-check-circle fs-2 opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #f59e0b, #fbbf24); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">RDV / Occupées</h6>
                        <h2 class="fw-bold mb-0">{{ ($stats['rdv_en_cours'] ?? 0) + ($stats['occupees'] ?? 0) }}</h2>
                    </div>
                    <i class="bi bi-calendar-check fs-2 opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #4b5563, #1f2937); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Maintenance</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['maintenance'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-shield-lock fs-2 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. TABLEAU DE BORD DES SALLES --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <h5 class="fw-bold m-0 text-dark">Planning & Disponibilité</h5>
                </div>
                
                <div class="col-md-4">
                    <form action="{{ route('salles.index') }}" method="GET" class="input-group input-group-sm border rounded-pill px-2 bg-light">
                        <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-transparent border-0 shadow-none" 
                               placeholder="Bâtiment, salle ou visiteur..." value="{{ request('search') }}">
                    </form>
                </div>

                <div class="col-md-4 text-end">
                    {{-- AJOUT DU BOUTON POUR ACCÉDER AUX RÉSERVATIONS --}}
                    <a href="{{ route('reservations.index') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 shadow-sm me-2">
                        <i class="bi bi-calendar-event me-1"></i> Réservations
                    </a>
                    <button class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddSalle">
                        <i class="bi bi-plus-lg me-1"></i> Nouvelle Salle
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-uppercase text-muted">
                        <th class="ps-4">1. N°</th> 
                        <th>2. Salle / Type</th>
                        <th>3. Localisation</th>
                        <th class="text-center">4. RDV DU JOUR</th>
                        <th>5. Statut</th>
                        <th class="text-end pe-4">6. Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salles as $index => $salle)
                    <tr>
                        <td class="ps-4 fw-bold text-muted">{{ $salles->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $salle->nom }}</div>
                            <span class="badge bg-info-subtle text-info small">{{ $salle->type }}</span>
                        </td>
                        <td>
                            <div class="small fw-bold">Bât. {{ $salle->batiment }}</div>
                            <span class="badge bg-light text-dark border fw-normal">
                                <i class="bi bi-geo-alt me-1"></i>{{ $salle->etage == 0 ? 'RDC' : $salle->etage . 'e étage' }}
                            </span>
                        </td>
                        
                        <td class="text-center">
                            @php
                                // On récupère le premier rendez-vous de la journée pour cette salle
                                $resaAuj = $salle->reservations()
                                            ->whereDate('date_reservation', now()->toDateString())
                                            ->orderBy('heure_debut', 'asc')
                                            ->first();
                            @endphp

                            @if($resaAuj)
                                <div class="d-flex flex-column align-items-center">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3">
                                        <i class="bi bi-clock-history me-1"></i> {{ \Carbon\Carbon::parse($resaAuj->heure_debut)->format('H:i') }}
                                    </span>
                                    <small class="text-dark fw-bold mt-1" style="font-size: 0.75rem;">{{ Str::limit($resaAuj->titre, 20) }}</small>
                                </div>
                            @else
                                <span class="text-muted small opacity-50 fst-italic">Libre toute la journée</span>
                            @endif
                        </td>

                        <td>
                            @php
                                $heureActuelle = now()->format('H:i');
                                $enCours = $salle->reservations()
                                            ->whereDate('date_reservation', now()->toDateString())
                                            ->where('heure_debut', '<=', $heureActuelle)
                                            ->where('heure_fin', '>=', $heureActuelle)
                                            ->exists();
                            @endphp

                            @if($salle->statut == 'Maintenance' || $salle->statut == 'Sécurité')
                                <span class="badge bg-dark w-100 py-2 rounded-pill">🔒 RESTREINT</span>
                            @elseif($salle->places_occupees > 0)
                                <span class="badge bg-danger w-100 py-2 rounded-pill">🔴 OCCUPÉE ({{ $salle->places_occupees }})</span>
                            @elseif($enCours)
                                <span class="badge bg-warning text-dark w-100 py-2 rounded-pill">🟠 RÉSERVÉE</span>
                            @else
                                <span class="badge bg-success w-100 py-2 rounded-pill">🟢 LIBRE</span>
                            @endif
                        </td>

                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <a href="{{ route('salles.show', $salle->id) }}" class="btn btn-outline-primary btn-sm rounded-circle me-1 shadow-sm" title="Voir l'audit">
                                    <i class="bi bi-shield-check"></i>
                                </a>
                                <form action="{{ route('salles.destroy', $salle->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle shadow-sm" onclick="return confirm('Supprimer définitivement cette salle ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted">Aucune salle disponible. Ajoutez-en une pour commencer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            {{ $salles->links() }}
        </div>
    </div>
</div>

{{-- MODAL AJOUT SALLE --}}
<div class="modal fade" id="modalAddSalle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('salles.store') }}" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Nouvelle Salle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Nom du Bureau / Salle</label>
                        <input type="text" name="nom" class="form-control rounded-3" placeholder="Ex: Bureau 101" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Type d'espace</label>
                        <select name="type" class="form-select rounded-3">
                            <option value="Réunion">Réunion</option>
                            <option value="Conférence">Conférence</option>
                            <option value="Bureau">Bureau</option>
                            <option value="Sécurité">Sécurité</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Bâtiment</label>
                        <input type="text" name="batiment" class="form-control rounded-3" placeholder="Bâtiment A" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Étage</label>
                        <select name="etage" class="form-select rounded-3">
                            <option value="0">RDC</option>
                            <option value="1">1er Étage</option>
                            <option value="2">2ème Étage</option>
                            <option value="3">3ème Étage</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Capacité Nominale</label>
                        <input type="number" name="capacite" class="form-control rounded-3" value="1" min="1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Seuil Sécurité (Max)</label>
                        <input type="number" name="capacite_max" class="form-control rounded-3" value="2" min="1" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Enregistrer la salle</button>
            </div>
        </form>
    </div>
</div>

@endsection