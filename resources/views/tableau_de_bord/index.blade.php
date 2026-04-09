@extends('layouts.principal')

@section('title', 'Tableau de Bord')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. En-tête avec heure dynamique et actions --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Tableau de Bord</h2>
            <p class="text-muted fw-bold mb-0 small">
                Nous sommes le {{ $dateSysteme ?? \Carbon\Carbon::now()->translatedFormat('d F Y') }} | 
                <span id="heure-live" class="badge rounded-pill px-3 py-2 ms-2 shadow-sm font-monospace border-0" 
                      style="background: linear-gradient(135deg, #2d8a42, #1e5c2c); color: #ffffff; font-size: 1rem; letter-spacing: 1px;">
                    {{ $heureSysteme ?? \Carbon\Carbon::now()->format('H:i:s') }}
                </span>
            </p>
        </div>
        <div class="d-flex gap-2">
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
                // CORRECTION : Utilisation de bi-people-fill et bi-calendar2-check-fill
                ['Visiteurs Jour', $stats['visiteurs_aujourdhui'] ?? 0, 'bi-people-fill', 'primary', '#3182ce'],
                ['Rendez-vous Jour', $stats['rdv_aujourdhui'] ?? 0, 'bi-calendar2-check-fill', 'info', '#38b2ac'],
                ['Présents', $stats['visiteurs_presents'] ?? 0, 'bi-door-open-fill', 'success', '#2d8a42'],
                ['Alertes Actives', $alertes_count ?? 0, 'bi-exclamation-triangle-fill', 'danger', '#e53e3e']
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
                        <h5 class="fw-bold mb-0 text-dark">Fréquentation du Mois (par Semaine)</h5>
                        <i class="bi bi-info-circle text-muted" data-bs-toggle="tooltip" title="Évolution hebdomadaire des entrées"></i>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div style="height: 320px;">
                        <canvas id="weeklyChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden h-100">
                        <div class="card-body p-4 position-relative">
                            <div class="d-flex align-items-center position-relative" style="z-index: 2;">
                                <div class="flex-shrink-0 bg-success bg-opacity-10 p-3 rounded-4 text-success me-3">
                                    <i class="bi bi-database-fill-check fs-3"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted small mb-1 text-uppercase fw-bold" style="letter-spacing: 0.5px;">Visites cumulées</h6>
                                    <h2 class="fw-bold mb-0 text-dark">{{ number_format($stats['total_global_visites'] ?? 0, 0, ',', ' ') }}</h2>
                                </div>
                            </div>
                            <div class="position-absolute end-0 bottom-0 p-2 opacity-10">
                                <i class="bi bi-graph-up-arrow fs-1 text-success" style="font-size: 4rem !important;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden h-100">
                        <div class="card-body p-4 position-relative">
                            <div class="d-flex align-items-center position-relative" style="z-index: 2;">
                                <div class="flex-shrink-0 bg-warning bg-opacity-10 p-3 rounded-4 text-warning me-3">
                                    {{-- CORRECTION : bi-journal-text --}}
                                    <i class="bi bi-journal-text fs-3"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted small mb-1 text-uppercase fw-bold" style="letter-spacing: 0.5px;">Total Rendez-vous</h6>
                                    <h2 class="fw-bold mb-0 text-dark">{{ number_format($stats['total_global_rdv'] ?? 0, 0, ',', ' ') }}</h2>
                                </div>
                            </div>
                            <div class="position-absolute end-0 bottom-0 p-2 opacity-10">
                                <i class="bi bi-calendar-range fs-1 text-warning" style="font-size: 4rem !important;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. Barre Latérale --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-0 px-4 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">Rendez-vous à venir</h5>
                    <a href="{{ route('rendez_vous.index') }}" class="btn btn-sm rounded-pill px-3 fw-bold small text-white shadow-sm" style="background-color: #2d8a42;">Voir tous</a>
                </div>
                <div class="card-body px-4 py-3">
                    @forelse($prochainsRDV as $rdv)
                    <div class="d-flex align-items-center mb-3 p-2 rounded-3 hover-light transition-all border-bottom border-light">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px; font-size: 0.9rem;">
                            {{ strtoupper(substr($rdv->visiteur->nom ?? 'V', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <h6 class="mb-0 fw-bold text-dark text-truncate">{{ $rdv->visiteur->nom ?? 'Inconnu' }}</h6>
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Agent: <strong class="text-dark">{{ $rdv->agent->nom_complet ?? $rdv->nom_hote ?? 'N/A' }}</strong></small>
                        </div>
                        <div class="text-end ms-2">
                            <div class="fw-bold text-dark mb-1" style="font-size: 0.75rem;">
                                {{ \Carbon\Carbon::parse($rdv->date_rdv)->format('d/m/Y') }}
                            </div>
                            <span class="badge bg-light text-primary border border-primary-subtle rounded-pill" style="font-size: 0.7rem;">
                                <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i') }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <p class="text-muted small mt-2 italic">Aucun rendez-vous à venir.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-0 px-4 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">Actuellement Présents</h5>
                    <a href="{{ route('visites.index', ['statut' => 'en_cours']) }}" class="btn btn-sm rounded-pill px-3 fw-bold small text-white shadow-sm" style="background-color: #2d8a42; text-decoration: none;">Voir tous</a>
                </div>
                <div class="card-body px-4 py-3">
                    @forelse($visiteursPresents as $present)
                    <div class="d-flex align-items-center mb-3 p-2 rounded-3 border-bottom border-light">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold small text-dark text-truncate" style="max-width: 140px;">{{ $present->visiteur->nom ?? 'Visiteur' }}</h6>
                            <small class="text-muted">Entré à {{ \Carbon\Carbon::parse($present->heure_entree)->format('H:i') }}</small>
                        </div>
                        <span class="badge bg-light text-success border border-success-subtle rounded-pill small" style="font-size: 0.65rem;">En salle</span>
                    </div>
                    @empty
                    <p class="text-center text-muted small py-3 italic">Personne dans les locaux.</p>
                    @endforelse
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 border-start border-danger border-4 bg-white">
                <div class="card-header bg-transparent border-0 px-4 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-danger mb-0">Alertes Sécurité</h5>
                    <a href="{{ route('alertes.index') }}" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold small shadow-sm">Détails</a>
                </div>
                <div class="card-body px-4 py-3">
                    @forelse($alertesActives as $alerte)
                    <div class="d-flex align-items-center mb-2 p-3 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-10 transition-all">
                        <div class="text-danger me-3 animate__animated animate__flash animate__infinite">
                            <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold small text-danger">{{ $alerte->sujet ?? $alerte->type }}</h6>
                            <small class="fw-bold d-block text-dark" style="font-size: 0.7rem;">Signalé à : {{ $alerte->created_at->format('H:i') }}</small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-2">
                        <i class="bi bi-shield-check text-success fs-3"></i>
                        <p class="text-success small fw-bold mb-0">Sécurité OK - Aucun incident</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .transition-hover { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .transition-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .hover-light:hover { background-color: #f8f9fa; }
    .transition-all { transition: all 0.2s ease; }
    .italic { font-style: italic; }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/chart.js') }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById('weeklyChart');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(45, 138, 66, 0.2)');
            gradient.addColorStop(1, 'rgba(45, 138, 66, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode(array_keys($fluxHebdomadaire ?? [])) !!},
                    datasets: [{
                        label: 'Visites',
                        data: {!! json_encode(array_values($fluxHebdomadaire ?? [])) !!},
                        borderColor: '#2d8a42',
                        borderWidth: 4,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointHoverRadius: 8,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#2d8a42',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            grid: { color: 'rgba(0,0,0,0.03)' },
                            ticks: { stepSize: 1 } 
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        function updateClock() {
            const timeSpan = document.getElementById('heure-live');
            if(timeSpan) {
                const now = new Date();
                timeSpan.textContent = now.toLocaleTimeString('fr-FR', {
                    hour: '2-digit', 
                    minute: '2-digit', 
                    second: '2-digit'
                });
            }
        }
        
        setInterval(updateClock, 1000);
        updateClock();

        setTimeout(() => { window.location.reload(); }, 300000);
    });
</script>
@endpush