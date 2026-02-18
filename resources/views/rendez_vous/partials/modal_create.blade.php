<div class="modal fade" id="modalCreateRDV" tabindex="-1" aria-labelledby="modalRDVLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            
            <div class="modal-header bg-primary text-white rounded-top-4 py-3">
                <h5 class="modal-title d-flex align-items-center" id="modalRDVLabel">
                    <i class="bi bi-calendar-plus fs-4 me-2"></i>
                    Nouveau Rendez-vous Professionnel
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('rendez_vous.store') }}" method="POST" id="formNouveauRDV">
                @csrf
                <input type="hidden" name="statut" value="en_attente">

                <div class="modal-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm rounded-3 border-0 mb-4">
                            <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon me-2"></i>Erreur de saisie</div>
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        {{-- 1. Visiteur --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark small text-uppercase">Visiteur <span class="text-danger">*</span></label>
                            <select name="visiteur_id" id="visiteur_id" class="form-select search-select @error('visiteur_id') is-invalid @enderror" required>
                                <option value="">Tapez pour rechercher un visiteur...</option>
                                @foreach(\App\Models\Visiteur::orderBy('nom')->get() as $visiteur)
                                    <option value="{{ $visiteur->id }}" {{ old('visiteur_id') == $visiteur->id ? 'selected' : '' }}>
                                        {{ strtoupper($visiteur->nom) }} {{ $visiteur->prenom }} 
                                        {{ $visiteur->entreprise ? "($visiteur->entreprise)" : "" }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- 2. Hôte --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small text-uppercase">Hôte <span class="text-danger">*</span></label>
                            <select name="agent_id" id="agent_id" class="form-select search-select @error('agent_id') is-invalid @enderror" required>
                                <option value="">Tapez pour choisir l'agent...</option>
                                @foreach(\App\Models\Agent::where('statut', 'Actif')->orderBy('nom_complet')->get() as $agent)
                                    <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>{{ $agent->nom_complet }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small text-uppercase">Email de l'hôte</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted small"></i></span>
                                <input type="email" id="email_hote" name="email_hote" class="form-control bg-light border-start-0 fw-medium" readonly value="{{ old('email_hote') }}">
                            </div>
                        </div>

                        <div class="col-12"><hr class="my-2 opacity-10"></div>

                        <div class="col-md-8">
                            <label class="form-label fw-bold text-dark small text-uppercase">Objet <span class="text-danger">*</span></label>
                            <input type="text" name="objet" class="form-control @error('objet') is-invalid @enderror" placeholder="Motif du RDV..." value="{{ old('objet') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">Type</label>
                            <select name="type_rdv" class="form-select fw-medium">
                                <option value="Professionnel" {{ old('type_rdv') == 'Professionnel' ? 'selected' : '' }}>Professionnel</option>
                                <option value="Personnel" {{ old('type_rdv') == 'Personnel' ? 'selected' : '' }}>Personnel</option>
                                <option value="Service" {{ old('type_rdv') == 'Service' ? 'selected' : '' }}>Service externe</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date_rendez_vous" id="date_rendez_vous" 
                                   class="form-control @error('date_rendez_vous') is-invalid @enderror" 
                                   min="{{ date('Y-m-d') }}" 
                                   value="{{ old('date_rendez_vous', date('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">Heure <span class="text-danger">*</span></label>
                            <input type="time" name="heure_debut" id="heure_debut" 
                                   class="form-control @error('heure_debut') is-invalid @enderror" 
                                   value="{{ old('heure_debut') }}" required>
                            <div class="form-text small" style="font-size: 0.75rem;">Horaires : 08h-12h30 | 13h30-16h00</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">Priorité</label>
                            <select name="priorite" class="form-select fw-bold">
                                <option value="Basse" {{ old('priorite') == 'Basse' ? 'selected' : '' }}>Basse</option>
                                <option value="Normale" {{ old('priorite', 'Normale') == 'Normale' ? 'selected' : '' }}>Normale</option>
                                <option value="Urgente" {{ old('priorite') == 'Urgente' ? 'selected' : '' }}>Urgente</option>
                                <option value="Très urgente" {{ old('priorite') == 'Très urgente' ? 'selected' : '' }}>Très urgente</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small text-uppercase">Bâtiment</label>
                            <input type="text" name="batiment" id="batiment" class="form-control bg-light fw-medium" readonly value="{{ old('batiment') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small text-uppercase">Bureau</label>
                            <input type="text" name="salle_bureau" id="salle_bureau" class="form-control bg-light fw-medium" readonly value="{{ old('salle_bureau') }}">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark small text-uppercase">Notes / Commentaires</label>
                            <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="2" placeholder="Informations complémentaires...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 rounded-bottom-4 p-3">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none fw-bold" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm fw-bold" id="btnSubmitRDV">
                        <i class="bi bi-check-circle-fill me-2"></i>CONFIRMER
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. TomSelect
    const selectConfig = {
        create: false,
        sortField: { field: "text", direction: "asc" },
        shouldOpen: function() {
            return this.control_input.value.length > 0;
        },
        onType: function(str) {
            if (str.length === 0) this.close();
        }
    };

    document.querySelectorAll('.search-select').forEach((el) => {
        if (!el.tomselect) new TomSelect(el, selectConfig);
    });

    // 2. Fetch Détails Agent
    const agentSelect = document.getElementById('agent_id');
    if (agentSelect && agentSelect.tomselect) {
        agentSelect.tomselect.on('change', function(value) {
            if(value) {
                fetch(`/administration/agents/details/${value}`)
                    .then(res => res.json())
                    .then(data => {
                        const agent = data.agent || data;
                        document.getElementById('email_hote').value = agent.email || '';
                        document.getElementById('batiment').value = agent.batiment || 'Siège';
                        document.getElementById('salle_bureau').value = agent.bureau || agent.salle_bureau || 'Standard';
                    })
                    .catch(err => console.error("Erreur lors de la récupération :", err));
            }
        });
    }

    // 3. Validation des règles (Horaires et Jours)
    const form = document.getElementById('formNouveauRDV');
    form.addEventListener('submit', function(e) {
        const inputDateValue = document.getElementById('date_rendez_vous').value;
        const inputHeure = document.getElementById('heure_debut').value;
        const inputHeureEl = document.getElementById('heure_debut');
        
        inputHeureEl.classList.remove('is-invalid');

        if (inputDateValue && inputHeure) {
            const dateParts = inputDateValue.split('-');
            const dateObj = new Date(dateParts[0], dateParts[1] - 1, dateParts[2]);
            const jourSemaine = dateObj.getDay(); // 0=Dim, 6=Sam
            const heureSaisie = inputHeure; 

            let messageErreur = "";

            // Règle 1 : Pas de week-end (Samedi=6, Dimanche=0)
            if (jourSemaine === 0 || jourSemaine === 6) {
                messageErreur = "Personne n'est au travail les samedis et dimanches.";
            }
            // Règle 2 : Pause déjeuner (12:30 - 13:30)
            else if (heureSaisie >= "12:30" && heureSaisie < "13:30") {
                messageErreur = "On ne peut pas prendre de rendez-vous entre 12h30 et 13h30 (Pause déjeuner).";
            }
            // Règle 3 : Heures de service (Fermé de 16:00 à 08:00)
            else if (heureSaisie < "08:00" || heureSaisie >= "16:00") {
                messageErreur = "Les bureaux sont fermés entre 16h00 et 08h00.";
            }

            if (messageErreur !== "") {
                e.preventDefault();
                alert("CRÉNEAU INDISPONIBLE : " + messageErreur);
                inputHeureEl.classList.add('is-invalid');
                return false;
            }
        }

        const btn = document.getElementById('btnSubmitRDV');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enregistrement...';
    });
});
</script>
