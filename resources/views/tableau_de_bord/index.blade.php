@extends('layouts.principal')

@section('title', 'Tableau de Bord')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. En-tête avec heure dynamique et actions --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Tableau de Bord</h2>
            <p class="text-muted fw-bold mb-0">
                Nous sommes le {{ $dateSysteme }} | 
                <span id="heure-live" class="badge bg-dark px-3 py-2 ms-1 shadow-sm">{{ $heureSysteme }}</span>
            </p>
        </div>
        <div class="d-flex gap-2">
            {{-- Nouveau : Accès rapide au mode Scan --}}
            <a href="{{ route('visites.scan-mode') }}" class="btn btn-outline-success rounded-pill px-4 shadow-sm fw-bold border-2">
                <i class="bi bi-qr-code-scan me-2"></i> Mode Scan
            </a>
            <a href="{{ route('visites.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold border-0" style="background-color: #2d8a42;">
                <i class="bi bi-plus-circle me-2"></i> Nouvel Enregistrement
            </a>
        </div>
    </div>

    {{-- 2. Indicateurs clés (Suivi du Jour) --}}
    <div class="row g-3 mb-4">
        @php
            $cards = [
                ['Visiteurs Jour', $stats['visiteurs_aujourdhui'] ?? 0, 'bi-people', 'primary', '#3182ce'],
                ['Rendez-vous du Jour', $stats['rdv_aujourdhui'] ?? 0, 'bi-calendar-check', 'info', '#38b2ac'],
                ['Présents', $stats['visiteurs_presents'] ?? 0, 'bi-person-badge', 'success', '#48bb78'],
                ['Alertes Actives', $stats['alertes_actives'] ?? 0, 'bi-exclamation-triangle', 'danger', '#e53e3e']
            ];
        @endphp
        @foreach($cards as $card)
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 transition-hover {{ $card[0] == 'Alertes Actives' && $card[1] > 0 ? 'border-start border-danger border-4 animate__animated animate__pulse animate__infinite' : '' }}">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase mb-1 fw-bold" style="font-size: 0.75rem;">{{ $card[0] }}</p>
                            <h3 class="fw-bold mb-0" style="color: {{ $card[4] }};">{{ $card[1] }}</h3>
                        </div>
                        <div class="bg-{{ $card[3] }} bg-opacity-10 text-{{ $card[3] }} rounded-3 p-3">
                            <i class="bi {{ $card[2] }} fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">
        {{-- 3. Zone Graphique et Totaux Historiques --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-0 p-4 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Fréquentation du Mois (par Semaine)</h5>
                        <i class="bi bi-info-circle text-muted" data-bs-toggle="tooltip" title="Évolution hebdomadaire des entrées"></i>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div style="height: 320px;">
                        <canvas id="weeklyChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- TOTAUX HISTORIQUES --}}
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                        <div class="card-body p-4 position-relative">
                            <div class="d-flex align-items-center position-relative" style="z-index: 2;">
                                <div class="flex-shrink-0 bg-success bg-opacity-10 p-3 rounded-4 text-success me-3">
                                    <i class="bi bi-database-fill-check fs-3"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted small mb-1 text-uppercase fw-bold" style="letter-spacing: 0.5px;">Total Visites cumulées</h6>
                                    <h2 class="fw-bold mb-0 text-dark">{{ number_format($stats['total_global_visites'] ?? 0, 0, ',', ' ') }}</h2>
                                </div>
                            </div>
                            <div class="position-absolute end-0 bottom-0 p-2 opacity-25">
                                <i class="bi bi-graph-up-arrow fs-1 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                        <div class="card-body p-4 position-relative">
                            <div class="d-flex align-items-center position-relative" style="z-index: 2;">
                                <div class="flex-shrink-0 bg-warning bg-opacity-10 p-3 rounded-4 text-warning me-3">
                                    <i class="bi bi-journal-text fs-3"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted small mb-1 text-uppercase fw-bold" style="letter-spacing: 0.5px;">Total Rendez-vous</h6>
                                    <h2 class="fw-bold mb-0 text-dark">{{ number_format($stats['total_global_rdv'] ?? 0, 0, ',', ' ') }}</h2>
                                </div>
                            </div>
                            <div class="position-absolute end-0 bottom-0 p-2 opacity-25">
                                <i class="bi bi-calendar-range fs-1 text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. Barre Latérale --}}
        <div class="col-lg-4">
            {{-- Prochains Rendez-vous --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-0 px-4 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">À venir</h5>
                    <a href="{{ route('rendez_vous.index') }}" class="btn btn-sm btn-light rounded-pill px-3 fw-bold text-primary">Voir tous</a>
                </div>
                <div class="card-body px-4 py-3">
                    @forelse($prochainsRDV as $rdv)
                    <div class="d-flex align-items-center mb-3 p-2 rounded-3 hover-light transition-all border-bottom border-light">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; font-size: 0.8rem;">
                            {{ substr($rdv->visiteur->nom, 0, 1) }}
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold small text-dark text-truncate" style="max-width: 150px;">{{ $rdv->visiteur->nom ?? 'Inconnu' }}</h6>
                            <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i') }}</small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x text-muted fs-2"></i>
                        <p class="text-muted small mt-2">Aucun rendez-vous</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Présents --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-0 px-4 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">Actuellement Présents</h5>
                    <span class="badge bg-success rounded-pill">{{ count($visiteursPresents) }}</span>
                </div>
                <div class="card-body px-4 py-3">
                    @forelse($visiteursPresents as $present)
                    <div class="d-flex align-items-center mb-3 p-2 rounded-3 border-bottom border-light">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold small text-dark">{{ $present->visiteur->nom ?? 'Visiteur' }}</h6>
                            <small class="text-muted">Entré à {{ \Carbon\Carbon::parse($present->heure_entree)->format('H:i') }}</small>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-muted small py-3">Personne actuellement</p>
                    @endforelse
                </div>
            </div>

            {{-- Alertes Sorties --}}
            <div class="card border-0 shadow-sm rounded-4 border-start border-danger border-4">
                <div class="card-header bg-transparent border-0 px-4 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-danger mb-0">Alertes Sorties</h5>
                    <a href="{{ route('alertes.index') }}" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold">Détails</a>
                </div>
                <div class="card-body px-4 py-3">
                    @forelse($alertesRecentes as $alerte)
                    <div class="d-flex align-items-center mb-2 p-3 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-10 shadow-xs">
                        <div class="text-danger me-3 ps-1">
                            <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold small text-danger">{{ $alerte->visiteur->nom }}</h6>
                            <small class="fw-bold d-block" style="font-size: 0.7rem;">Retard de sortie : {{ \Carbon\Carbon::parse($alerte->heure_sortie_prevue)->format('H:i') }}</small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-2">
                        <i class="bi bi-shield-check text-success fs-3"></i>
                        <p class="text-success small fw-bold mb-0">Sécurité OK - Aucun retard</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .transition-hover { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .transition-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .hover-light:hover { background-color: #f8f9fa; }
    .transition-all { transition: all 0.2s ease; }
</style>
@endpush

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Initialisation du Graphique
        const ctx = document.getElementById('weeklyChart').getContext('2d');
        
        // Création d'un dégradé pour le graphique
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(45, 138, 66, 0.2)');
        gradient.addColorStop(1, 'rgba(45, 138, 66, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_keys($fluxHebdomadaire)) !!},
                datasets: [{
                    label: 'Visites hebdomadaires',
                    data: {!! json_encode(array_values($fluxHebdomadaire)) !!},
                    borderColor: '#2d8a42',
                    borderWidth: 4,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#2d8a42',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        titleFont: { size: 14 },
                        bodyFont: { size: 13 },
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false },
                        ticks: { stepSize: 1, color: '#64748b' } 
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { color: '#64748b' }
                    }
                }
            }
        });

        // 2. Heure dynamique
        setInterval(() => {
            const now = new Date();
            const timeSpan = document.getElementById('heure-live');
            if(timeSpan) {
                timeSpan.textContent = now.toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit', second:'2-digit'});
            }
        }, 1000);

        // 3. Auto-Actualisation (toutes les 5 minutes)
        setTimeout(() => { window.location.reload(); }, 300000);
    });
</script>
@endsection