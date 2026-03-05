<div class="modal fade" id="modalCreateRDV" tabindex="-1" aria-labelledby="modalRDVLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header bg-success text-white rounded-top-4 py-3">
                <h5 class="modal-title d-flex align-items-center" id="modalRDVLabel">
                    <i class="bi bi-calendar-plus fs-4 me-2"></i>
                    Nouveau Rendez-vous Professionnel
                </h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('rendez_vous.store') }}" method="POST" id="formNouveauRDV">
                @csrf
                <input type="hidden" name="statut" value="en_attente">

                <div class="modal-body p-4">
                    <div class="row g-3">

                        {{-- 1. Sélection du Visiteur --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark small text-uppercase">
                                Visiteur <span class="text-danger">*</span>
                            </label>

                            <select name="visiteur_id"
                                    id="visiteur_select"
                                    class="form-select select2 border-success shadow-sm"
                                    required>
                                <option value="">Rechercher ou sélectionner un visiteur...</option>

                                @foreach (\App\Models\Visiteur::orderBy('nom')->get() as $visiteur)
                                    <option value="{{ $visiteur->id }}">
                                        {{ strtoupper($visiteur->nom) }} {{ $visiteur->prenom }}
                                        {{ $visiteur->entreprise ? "($visiteur->entreprise)" : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- 2. Sélection de l'Agent --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small text-uppercase">
                                Agent <span class="text-danger">*</span>
                            </label>

                            <select name="agent_id"
                                    id="agent_id"
                                    class="form-select select2 border-success shadow-sm"
                                    required>
                                <option value="">Rechercher l'agent...</option>

                                @foreach (\App\Models\Agent::where('statut', 'Actif')->orderBy('nom_complet')->get() as $agent)
                                    <option value="{{ $agent->id }}"
                                            data-email="{{ $agent->email }}"
                                            data-bureau="{{ $agent->salle->nom ?? 'Non défini' }}"
                                            data-batiment="{{ $agent->salle->batiment->nom ?? 'Siège' }}">
                                        {{ $agent->nom_complet }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small text-uppercase">
                                Email de correspondance
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-white border-success">
                                    <i class="bi bi-envelope text-success"></i>
                                </span>
                                <input type="email"
                                       id="email_agent"
                                       class="form-control bg-light border-success fw-medium"
                                       placeholder="Email auto-rempli"
                                       readonly>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="my-2 opacity-10">
                        </div>

                        {{-- 3. Détails du RDV --}}
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-dark small text-uppercase">
                                Objet <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="objet"
                                   class="form-control border-success"
                                   list="liste_objets"
                                   placeholder="Ex: Signature contrat..."
                                   required>

                            <datalist id="liste_objets">
                                <option value="Signature de contrat">
                                <option value="Entretien d'embauche">
                                <option value="Réunion de travail">
                                <option value="Livraison matériel">
                            </datalist>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">Type</label>
                            <select name="type_rdv" class="form-select border-success">
                                <option value="Professionnel">Professionnel</option>
                                <option value="Personnel">Personnel</option>
                                <option value="Service">Service externe</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">Priorité</label>
                            <select name="priorite" class="form-select fw-bold border-success">
                                <option value="Basse">Basse</option>
                                <option value="Normale" selected>Normale</option>
                                <option value="Urgente">Urgente</option>
                                <option value="Très urgente">Très urgente</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">
                                Date <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="date_rdv"
                                   id="date_rdv"
                                   class="form-control border-success"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ date('Y-m-d') }}"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">
                                Heure <span class="text-danger">*</span>
                            </label>

                            <input type="time"
                                   name="heure_debut"
                                   id="heure_debut"
                                   class="form-control border-success"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">Bâtiment</label>
                            <input type="text"
                                   id="batiment_display"
                                   class="form-control bg-light fw-medium border-success"
                                   readonly
                                   placeholder="Auto...">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">Bureau</label>
                            <input type="text"
                                   id="salle_bureau_display"
                                   class="form-control bg-light fw-medium border-success"
                                   readonly
                                   placeholder="Auto...">
                        </div>

                    </div>
                </div>

                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" id="btnConfirmRDV" class="btn btn-success px-5 shadow-sm fw-bold">
                        <span id="btnText">CONFIRMER</span>
                        <span id="btnLoader" class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // 1. Initialisation de Select2
    $('.select2').each(function() {
        $(this).select2({
            theme: "bootstrap-5",
            width: '100%',
            dropdownParent: $('#modalCreateRDV')
        });
    });

    // 2. Gestion auto des infos de l'agent
    const agentSelect = document.getElementById('agent_id');
    function updateAgentInfo() {
        const selected = agentSelect.options[agentSelect.selectedIndex];
        if (selected && selected.value !== "") {
            document.getElementById('email_agent').value = selected.getAttribute('data-email') || '';
            document.getElementById('salle_bureau_display').value = selected.getAttribute('data-bureau') || '';
            document.getElementById('batiment_display').value = selected.getAttribute('data-batiment') || '';
        } else {
            document.getElementById('email_agent').value = '';
            document.getElementById('salle_bureau_display').value = '';
            document.getElementById('batiment_display').value = '';
        }
    }
    $('#agent_id').on('change', updateAgentInfo);

    // 3. Gestion de la soumission pour éviter le chargement infini
    const form = document.getElementById('formNouveauRDV');
    const btn = document.getElementById('btnConfirmRDV');
    const btnText = document.getElementById('btnText');
    const btnLoader = document.getElementById('btnLoader');

    form.addEventListener('submit', function() {
        // Désactive le bouton et montre le spinner
        btn.disabled = true;
        btnText.classList.add('d-none');
        btnLoader.classList.remove('d-none');
    });
});
</script>