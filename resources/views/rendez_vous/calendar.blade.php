@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h3 class="fw-bold"><i class="bi bi-calendar3 text-primary me-2"></i>Agenda Interactif</h3>
            <p class="text-muted">Consultez et gérez les flux de visiteurs visuellement.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('rendez_vous.index') }}" class="btn btn-outline-primary rounded-pill">
                <i class="bi bi-list-ul me-2"></i>Vue Liste
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
<style>
    :root { --fc-border-color: #f0f2f5; --fc-today-bg-color: rgba(13, 110, 253, 0.05); }
    .fc .fc-button-primary { background-color: #0d6efd; border-color: #0d6efd; border-radius: 20px; padding: 5px 15px; }
    .fc-event { cursor: pointer; border: none; padding: 2px 5px; border-radius: 4px; }
    .fc-v-event { background-color: #0d6efd; }
</style>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/locales/fr.global.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'fr',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: [
                @foreach($rendezVous as $rdv)
                {
                    title: '{{ $rdv->visiteur->nom }} -> {{ $rdv->hote->name ?? "Inconnu" }}',
                    start: '{{ $rdv->date_rendez_vous->format("Y-m-d") }}T{{ $rdv->heure_debut }}',
                    color: '{{ $rdv->priorite == "Très urgente" ? "#dc3545" : ($rdv->priorite == "Urgente" ? "#ffc107" : "#0d6efd") }}',
                    extendedProps: {
                        motif: '{{ $rdv->objet }}',
                        statut: '{{ $rdv->statut }}'
                    }
                },
                @endforeach
            ],
            eventClick: function(info) {
                alert('Détails : ' + info.event.title + '\nObjet : ' + info.event.extendedProps.motif);
            }
        });
        calendar.render();
    });
</script>
@endsection