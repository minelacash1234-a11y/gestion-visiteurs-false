<div class="modal fade" id="modalEditRDV{{ $rdv->id }}" tabindex="-1" aria-labelledby="modalEditRDVLabel{{ $rdv->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            
            <div class="modal-header bg-warning text-dark rounded-top-4 py-3">
                <h5 class="modal-title d-flex align-items-center" id="modalEditRDVLabel{{ $rdv->id }}">
                    <i class="bi bi-pencil-square fs-4 me-2"></i>
                    Modifier le Rendez-vous #{{ str_pad($rdv->id, 5, '0', STR_PAD_LEFT) }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('rendez_vous.update', $rdv->id) }}" method="POST" class="formEditRDV">
                @csrf
                @method('PUT')

                <div class="modal-body p-4">
                    {{-- Affichage des erreurs spécifique à ce formulaire --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 small">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        
                        {{-- 1. Visiteur (Lecture seule pour des raisons d'intégrité) --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark small text-uppercase">Visiteur</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 fw-bold" 
                                    value="{{ $rdv->visiteur->nom ?? 'Inconnu' }} {{ $rdv->visiteur->prenom ?? '' }}" readonly>
                                <input type="hidden" name="visiteur_id" value="{{ $rdv->visiteur_id }}">
                            </div>
                        </div>

                        {{-- 2. Hôte (Agent) --}}
                        <div class="col-md-6">
                            <label for="agent_id_{{ $rdv->id }}" class="form-label fw-bold text-dark small text-uppercase">Hôte (Agent) <span class="text-danger">*</span></label>
                            <select name="agent_id" id="agent_id_{{ $rdv->id }}" class="form-select edit-agent-select shadow-sm" data-rdv-id="{{ $rdv->id }}" required>
                                <option value="">Choisir un agent...</option>
                                @foreach(\App\Models\Agent::where('statut', 'Actif')->orderBy('nom')->get() as $agent)
                                    <option value="{{ $agent->id }}" 
                                        data-batiment="{{ $agent->batiment }}" 
                                        data-salle="{{ $agent->bureau ?? $agent->salle_bureau }}"
                                        {{ $rdv->agent_id == $agent->id ? 'selected' : '' }}>
                                        {{ $agent->nom_complet ?? $agent->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- 3. Statut du RDV --}}
                        <div class="col-md-6">
                            <label for="statut_{{ $rdv->id }}" class="form-label fw-bold text-dark small text-uppercase">Statut du RDV</label>
                            <select name="statut" id="statut_{{ $rdv->id }}" class="form-select fw-bold shadow-sm">
                                <option value="en_attente" {{ $rdv->statut == 'en_attente' ? 'selected' : '' }}>⏳ En attente</option>
                                <option value="confirme" {{ $rdv->statut == 'confirme' ? 'selected' : '' }}>✅ Confirmé / Prêt</option>
                                <option value="reprogramme" {{ $rdv->statut == 'reprogramme' ? 'selected' : '' }}>📅 Reprogrammé</option>
                                <option value="annule" {{ $rdv->statut == 'annule' ? 'selected' : '' }}>🚫 Annulé</option>
                                <option value="refuse" {{ $rdv->statut == 'refuse' ? 'selected' : '' }}>❌ Refusé</option>
                            </select>
                        </div>

                        <div class="col-12"><hr class="my-1 opacity-10"></div>

                        {{-- 4. Informations Temporelles --}}
                        <div class="col-md-6">
                            <label for="date_rendez_vous_{{ $rdv->id }}" class="form-label fw-bold text-dark small text-uppercase">Date du rendez-vous</label>
                            <input type="date" name="date_rendez_vous" id="date_rendez_vous_{{ $rdv->id }}" class="form-control shadow-sm" 
                                value="{{ \Carbon\Carbon::parse($rdv->date_rendez_vous)->format('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="heure_debut_{{ $rdv->id }}" class="form-label fw-bold text-dark small text-uppercase">Heure prévue</label>
                            <input type="time" name="heure_debut" id="heure_debut_{{ $rdv->id }}" class="form-control shadow-sm" 
                                value="{{ \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i') }}" step="60" required>
                        </div>

                        {{-- 5. Objet et Priorité --}}
                        <div class="col-md-8">
                            <label for="objet_{{ $rdv->id }}" class="form-label fw-bold text-dark small text-uppercase">Objet <span class="text-danger">*</span></label>
                            <input type="text" name="objet" id="objet_{{ $rdv->id }}" class="form-control shadow-sm" value="{{ $rdv->objet }}" required autocomplete="off">
                        </div>

                        <div class="col-md-4">
                            <label for="priorite_{{ $rdv->id }}" class="form-label fw-bold text-dark small text-uppercase">Priorité</label>
                            <select name="priorite" id="priorite_{{ $rdv->id }}" class="form-select shadow-sm">
                                <option value="Basse" {{ $rdv->priorite == 'Basse' ? 'selected' : '' }}>🟢 Basse</option>
                                <option value="Normale" {{ $rdv->priorite == 'Normale' ? 'selected' : '' }}>🔵 Normale</option>
                                <option value="Urgente" {{ $rdv->priorite == 'Urgente' ? 'selected' : '' }}>🟠 Urgente</option>
                                <option value="Très urgente" {{ $rdv->priorite == 'Très urgente' ? 'selected' : '' }}>🔴 Très urgente</option>
                            </select>
                        </div>

                        {{-- 6. Localisation (Lecture seule, gérée par l'agent sélectionné) --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small text-uppercase">Bâtiment / Étage</label>
                            <input type="text" name="batiment" id="batiment_{{ $rdv->id }}" class="form-control bg-light" 
                                value="{{ $rdv->batiment }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small text-uppercase">Bureau / Salle</label>
                            <input type="text" name="salle_bureau" id="salle_bureau_{{ $rdv->id }}" class="form-control bg-light" 
                                value="{{ $rdv->salle_bureau }}" readonly>
                        </div>

                        <div class="col-12">
                            <label for="notes_{{ $rdv->id }}" class="form-label fw-bold text-dark small text-uppercase">Notes additionnelles</label>
                            <textarea name="notes" id="notes_{{ $rdv->id }}" class="form-control shadow-sm" rows="2" placeholder="Informations complémentaires...">{{ $rdv->notes }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 rounded-bottom-4 p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning fw-bold px-4 rounded-pill shadow-sm text-dark">
                        <i class="bi bi-check-circle me-1"></i> ENREGISTRER LES MODIFICATIONS
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script pour mettre à jour les bureaux automatiquement (à placer en bas de votre vue principale) --}}
<script>
document.querySelectorAll('.edit-agent-select').forEach(select => {
    select.addEventListener('change', function() {
        const rdvId = this.dataset.rdvId;
        const selectedOption = this.options[this.selectedIndex];
        
        const batimentInput = document.getElementById('batiment_' + rdvId);
        const salleInput = document.getElementById('salle_bureau_' + rdvId);
        
        if (selectedOption.value) {
            batimentInput.value = selectedOption.dataset.batiment || '';
            salleInput.value = selectedOption.dataset.salle || '';
        } else {
            batimentInput.value = '';
            salleInput.value = '';
        }
    });
});
</script>s