@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4 bg-light min-vh-100">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h3 class="fw-bold text-dark">
                <i class="bi bi-calendar3 text-primary me-2"></i>Agenda Interactif
            </h3>
            <p class="text-muted">Consultez et gérez les flux de visiteurs visuellement.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('rendez_vous.index') }}" class="btn btn-outline-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-list-ul me-2"></i>Vue Liste
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            {{-- Le calendrier s'affichera ici --}}
            <div id="calendar"></div>
        </div>
    </div>
</div>

{{-- Modale pour les détails du rendez-vous --}}
<div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalTitle">Détails de la visite</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary p-3 rounded-3 me-3">
                        <i class="bi bi-person-badge fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Visiteur</span>
                        <strong id="modalVisitor" class="fs-5"></strong>
                    </div>
                </div>
                <div class="mb-3">
                    <span class="text-muted small d-block">Objet du RDV</span>
                    <p id="modalMotif" class="fw-medium mb-0"></p>
                </div>
                <div class="row">
                    <div class="col-6">
                        <span class="text-muted small d-block">Heure</span>
                        <p id="modalTime" class="fw-medium"></p>
                    </div>
                    <div class="col-6">
                        <span class="text-muted small d-block">Statut</span>
                        <span id="modalStatus" class="badge rounded-pill"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
{{-- REMPLACEMENT DU CDN PAR LE CHEMIN LOCAL --}}
<link href="{{ asset('css/fullcalendar/main.min.css') }}" rel="stylesheet" />
<style>
    :root { 
        --fc-border-color: #f0f2f5; 
        --fc-today-bg-color: rgba(13, 110, 253, 0.05); 
        --fc-button-hover-bg-color: #0b5ed7;
    }
    .fc .fc-toolbar-title { font-weight: 700; color: #334155; }
    .fc .fc-button-primary { background-color: #0d6efd; border: none; border-radius: 8px; font-weight: 500; text-transform: capitalize; }
    .fc-event { cursor: pointer; border: none !important; padding: 3px 6px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    #calendar { background: #fff; padding: 10px; border-radius: 10px; min-height: 600px; }
</style>
@endpush

@push('scripts')
{{-- REMPLACEMENT DES CDN PAR LES FICHIERS LOCAUX --}}
<script src="{{ asset('js/fullcalendar/main.min.js') }}"></script>
<script src="{{ asset('js/fullcalendar/locales/fr.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        if (!calendarEl) return;

        const eventModal = new bootstrap.Modal(document.getElementById('eventModal'));

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'fr',
            timeZone: 'local',
            height: 'auto',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek'
            },
            buttonText: {
                today: "Aujourd'hui",
                month: "Mois",
                week: "Semaine"
            },
            events: [
                @foreach($rendezVous as $rdv)
                {
                    title: "{{ addslashes(($rdv->visiteur->nom ?? 'Inconnu') . ' ' . ($rdv->visiteur->prenom ?? '')) }}",
                    start: "{{ \Carbon\Carbon::parse($rdv->date_rdv)->format('Y-m-d') }}T{{ $rdv->heure_debut }}",
                    color: "{{ ($rdv->priorite ?? '') == 'Très urgente' ? '#dc3545' : (($rdv->priorite ?? '') == 'Urgente' ? '#fd7e14' : '#0d6efd') }}",
                    extendedProps: {
                        motif: "{{ addslashes($rdv->objet ?? 'Aucun objet') }}",
                        statut: "{{ $rdv->statut ?? 'En attente' }}",
                        heure: "{{ substr($rdv->heure_debut ?? '00:00', 0, 5) }}",
                        hote: "{{ addslashes($rdv->agent->nom_complet ?? ($rdv->nom_hote ?? 'N/A')) }}"
                    }
                },
                @endforeach
            ],
            eventClick: function(info) {
                document.getElementById('modalVisitor').innerText = info.event.title;
                document.getElementById('modalMotif').innerText = info.event.extendedProps.motif;
                document.getElementById('modalTime').innerText = info.event.extendedProps.heure;
                
                const statusBadge = document.getElementById('modalStatus');
                const rawStatut = info.event.extendedProps.statut;
                statusBadge.innerText = rawStatut.toUpperCase();
                
                // Gestion des classes de couleurs dynamiques
                statusBadge.className = 'badge rounded-pill ' + 
                    (rawStatut === 'confirme' || rawStatut === 'terminé' ? 'bg-success' : 
                    (rawStatut === 'annule' ? 'bg-danger' : 'bg-warning text-dark'));

                eventModal.show();
            }
        });
        
        calendar.render();
    });
</script>
@endpush