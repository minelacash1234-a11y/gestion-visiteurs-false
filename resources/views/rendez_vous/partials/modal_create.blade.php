<link href="{{ asset('css/tom-select.bootstrap5.min.css') }}" rel="stylesheet">
<script src="{{ asset('js/tom-select.complete.min.js') }}"></script>

<div class="modal fade" id="modalCreateRDV" tabindex="-1" aria-labelledby="modalRDVLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4 py-3">
                <h5 class="modal-title d-flex align-items-center" id="modalRDVLabel">
                    <i class="bi bi-calendar-plus fs-4 me-2"></i> Nouveau Rendez-vous Professionnel
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('rendez_vous.store') }}" method="POST" id="formNouveauRDV">
                @csrf
                <input type="hidden" name="statut" value="en_attente">

                <div class="modal-body p-4">
                    <div class="row g-3">
                        {{-- 1. Visiteur --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark small text-uppercase">Visiteur <span class="text-danger">*</span></label>
                            <select name="visiteur_id" id="visiteur_id" class="form-select search-select" required>
                                <option value="">Rechercher un visiteur...</option>
                                @foreach(\App\Models\Visiteur::orderBy('nom')->get() as $visiteur)
                                    <option value="{{ $visiteur->id }}">
                                        {{ strtoupper($visiteur->nom) }} {{ $visiteur->prenom }} 
                                        {{ $visiteur->entreprise ? "($visiteur->entreprise)" : "" }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- 2. Agent --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small text-uppercase">Agent <span class="text-danger">*</span></label>
                            <select name="agent_id" id="agent_id" class="form-select search-select" required>
                                <option value="">Rechercher un agent...</option>
                                @foreach(\App\Models\Agent::where('statut', 'Actif')->orderBy('nom_complet')->get() as $agent)
                                    <option value="{{ $agent->id }}">{{ $agent->nom_complet }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small text-uppercase">Email Agent</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted small"></i></span>
                                <input type="email" id="email_agent" name="email_agent" class="form-control bg-light border-start-0 fw-medium" readonly>
                            </div>
                        </div>

                        <div class="col-12"><hr class="my-2 opacity-10"></div>

                        {{-- 3. Infos RDV --}}
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-dark small text-uppercase">Objet <span class="text-danger">*</span></label>
                            <input type="text" name="objet" class="form-control" list="liste_objets" placeholder="Ex: Signature contrat, Entretien..." required>
                            <datalist id="liste_objets">
                                <option value="Signature de contrat">
                                <option value="Entretien d'embauche">
                                <option value="Réunion de travail">
                                <option value="Livraison matériel">
                                <option value="Maintenance / Réparation">
                            </datalist>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">Type</label>
                            <select name="type_rdv" class="form-select">
                                <option value="Professionnel">Professionnel</option>
                                <option value="Personnel">Personnel</option>
                                <option value="Service">Service externe</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">Priorité</label>
                            <select name="priorite" class="form-select fw-bold">
                                <option value="Basse">Basse</option>
                                <option value="Normale" selected>Normale</option>
                                <option value="Urgente">Urgente</option>
                                <option value="Très urgente">Très urgente</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date_rendez_vous" id="date_rendez_vous" class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">Heure <span class="text-danger">*</span></label>
                            <input type="time" name="heure_debut" id="heure_debut" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">Bâtiment / Étage</label>
                            <input type="text" name="batiment" id="batiment" class="form-control bg-light fw-medium" readonly placeholder="Auto...">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">Bureau</label>
                            <input type="text" name="salle_bureau" id="salle_bureau" class="form-control bg-light fw-medium" readonly placeholder="Auto...">
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm fw-bold" id="btnSubmitRDV">CONFIRMER</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Initialisation TomSelect (Recherche dynamique)
    const initSearch = () => {
        document.querySelectorAll('.search-select').forEach((el) => {
            if (typeof TomSelect !== "undefined" && !el.tomselect) {
                new TomSelect(el, {
                    create: false,
                    placeholder: "🔍 Rechercher dans la liste...",
                    onDropdownOpen: function() { 
                        this.focus(); 
                    }
                });
            }
        });
    };

    initSearch();

    // 2. Récupération des détails de l'Agent
    const agentSelect = document.getElementById('agent_id');
    const updateAgentDetails = (value) => {
        if(value) {
            fetch(`/administration/agents/details/${value}`)
                .then(res => res.json())
                .then(data => {
                    // Mise à jour de l'email agent
                    document.getElementById('email_agent').value = data.email || '';
                    // Mise à jour du bâtiment et de la salle
                    document.getElementById('batiment').value = data.salle ? (data.salle.etage || 'RDC') : 'Siège';
                    document.getElementById('salle_bureau').value = data.salle ? data.salle.nom : 'Non assigné';
                });
        }
    };

    if (agentSelect) {
        agentSelect.addEventListener('change', (e) => updateAgentDetails(e.target.value));
    }

    // 3. Validation stricte des horaires (Contraintes du 2026-02-09)
    const form = document.getElementById('formNouveauRDV');
    form.addEventListener('submit', function(e) {
        const inputDate = document.getElementById('date_rendez_vous').value;
        const inputHeure = document.getElementById('heure_debut').value;
        const dateObj = new Date(inputDate);
        const jourSemaine = dateObj.getDay(); // 0 = Dimanche, 6 = Samedi

        if (jourSemaine === 0 || jourSemaine === 6) {
            e.preventDefault();
            alert("❌ Les bureaux sont fermés les samedis et dimanches.");
        } else if (inputHeure >= "12:30" && inputHeure < "13:30") {
            e.preventDefault();
            alert("⏳ Pause déjeuner : Aucun rendez-vous entre 12h30 et 13h30.");
        } else if (inputHeure < "08:00" || inputHeure >= "16:00") {
            e.preventDefault();
            alert("🌙 En dehors des heures de service. Veuillez choisir entre 08h00 et 16h00.");
        }
    });
});
</script>