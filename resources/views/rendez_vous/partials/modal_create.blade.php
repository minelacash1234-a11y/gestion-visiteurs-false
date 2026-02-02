<div class="modal fade" id="modalRDV" tabindex="-1" aria-labelledby="modalRDVLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            
            <div class="modal-header bg-primary text-white rounded-top-4 py-3">
                <h5 class="modal-title d-flex align-items-center" id="modalRDVLabel">
                    <i class="bi bi-calendar-plus fs-4 me-2"></i>
                    Nouveau Rendez-vous
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('rendez_vous.store') }}" method="POST">
                @csrf
                
                {{-- 1. Sécurité : Statut par défaut pour forcer l'enregistrement --}}
                <input type="hidden" name="statut" value="en_attente">

                <div class="modal-body p-4">
                    <div class="row g-3">
                        
                        {{-- 2. Sélection du Visiteur --}}
                        <div class="col-md-12">
                            <label for="visiteur_id" class="form-label fw-bold text-dark">Visiteur <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                <select name="visiteur_id" id="visiteur_id" class="form-select border-start-0 @error('visiteur_id') is-invalid @enderror" required>
                                    <option value="" selected disabled>Choisir un visiteur...</option>
                                    @php
                                        // On récupère les visiteurs directement ici pour être sûr qu'ils existent
                                        $visiteurs = \App\Models\Visiteur::orderBy('nom')->get();
                                    @endphp
                                    @foreach($visiteurs as $visiteur)
                                        <option value="{{ $visiteur->id }}" {{ old('visiteur_id') == $visiteur->id ? 'selected' : '' }}>
                                            {{ strtoupper($visiteur->nom) }} {{ $visiteur->prenom }} 
                                            ({{ $visiteur->organisation ?? 'Individuel' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('visiteur_id') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        {{-- 3. Informations de l'Hôte --}}
                        <div class="col-md-6">
                            <label for="nom_hote" class="form-label fw-bold text-dark">Nom de l'hôte <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person-badge text-muted"></i></span>
                                <input type="text" name="nom_hote" id="nom_hote" class="form-control border-start-0 @error('nom_hote') is-invalid @enderror" 
                                       placeholder="Nom de l'agent..." 
                                       list="hote_suggestions" required autocomplete="off" value="{{ old('nom_hote') }}">
                                
                                <datalist id="hote_suggestions">
                                    @foreach(\App\Models\User::all() as $user)
                                        <option value="{{ $user->name }}">
                                    @endforeach
                                </datalist>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="email_hote" class="form-label fw-bold text-dark">Email de l'hôte <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email_hote" id="email_hote" class="form-control border-start-0 @error('email_hote') is-invalid @enderror" 
                                       placeholder="agent@entreprise.com" required value="{{ old('email_hote') }}">
                            </div>
                            <small class="text-muted small">L'hôte recevra un mail pour valider le RDV.</small>
                        </div>

                        <div class="col-12">
                            <hr class="my-2 opacity-25">
                        </div>

                        {{-- 4. Détails du RDV --}}
                        <div class="col-md-12">
                            <label for="objet" class="form-label fw-bold text-dark">Objet du RDV <span class="text-danger">*</span></label>
                            <input type="text" name="objet" id="objet" class="form-control @error('objet') is-invalid @enderror" placeholder="Ex: Réunion technique, Entretien..." required value="{{ old('objet') }}">
                        </div>

                        <div class="col-md-4">
                            <label for="date_prevue" class="form-label fw-bold text-dark">Date prévue <span class="text-danger">*</span></label>
                            {{-- Note: name="date_prevue" doit correspondre à votre logique de contrôleur --}}
                            <input type="date" name="date_prevue" id="date_prevue" class="form-control @error('date_prevue') is-invalid @enderror" 
                                   value="{{ old('date_prevue', date('Y-m-d')) }}" 
                                   min="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="heure_debut" class="form-label fw-bold text-dark">Heure de début <span class="text-danger">*</span></label>
                            <input type="time" name="heure_debut" id="heure_debut" class="form-control @error('heure_debut') is-invalid @enderror" required value="{{ old('heure_debut') }}">
                        </div>

                        <div class="col-md-4">
                            <label for="priorite" class="form-label fw-bold text-dark">Priorité</label>
                            <select name="priorite" id="priorite" class="form-select">
                                <option value="Normale" {{ old('priorite') == 'Normale' ? 'selected' : '' }}>Normale</option>
                                <option value="Urgente" {{ old('priorite') == 'Urgente' ? 'selected' : '' }}>Urgente</option>
                                <option value="Très urgente" {{ old('priorite') == 'Très urgente' ? 'selected' : '' }}>Très urgente</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="batiment" class="form-label fw-bold text-dark">Bâtiment / Site</label>
                            <input type="text" name="batiment" id="batiment" class="form-control" placeholder="Ex: Siège Social" value="{{ old('batiment') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="salle_bureau" class="form-label fw-bold text-dark">Salle / Bureau</label>
                            <input type="text" name="salle_bureau" id="salle_bureau" class="form-control" placeholder="Ex: Bureau 102" value="{{ old('salle_bureau') }}">
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label fw-bold text-dark">Notes complémentaires</label>
                            <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="Informations additionnelles...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 rounded-bottom-4 p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm fw-bold">
                        <i class="bi bi-send me-1"></i> Envoyer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>