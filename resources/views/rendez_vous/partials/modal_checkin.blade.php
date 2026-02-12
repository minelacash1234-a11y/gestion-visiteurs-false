<div class="modal fade" id="modalCheckin{{ $rdv->id }}" tabindex="-1" aria-labelledby="modalCheckinLabel{{ $rdv->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            
            <div class="modal-header bg-success text-white rounded-top-4 py-3">
                <h5 class="modal-title d-flex align-items-center" id="modalCheckinLabel{{ $rdv->id }}">
                    <i class="bi bi-box-arrow-in-right fs-4 me-2"></i>
                    Confirmation d'arrivée
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('rendez_vous.checkin', $rdv->id) }}" method="POST">
                @csrf
                
                <div class="modal-body p-4 text-center">
                    {{-- Section Profil Visiteur --}}
                    <div class="mb-4">
                        <div class="avatar-lg mx-auto bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" 
                             style="width: 90px; height: 90px; border: 3px solid #198754; overflow: hidden;">
                            @if($rdv->visiteur && $rdv->visiteur->photo)
                                <img src="{{ asset('storage/'.$rdv->visiteur->photo) }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <span class="fs-1 fw-bold text-success">
                                    {{ strtoupper(substr($rdv->visiteur->nom ?? 'V', 0, 1)) }}
                                </span>
                            @endif
                        </div>
                        <h4 class="fw-bold text-dark mb-1">
                            {{ $rdv->visiteur->nom ?? 'Visiteur' }} {{ $rdv->visiteur->prenom ?? '' }}
                        </h4>
                        
                        <span class="badge bg-light text-muted border px-3">
                            <i class="bi bi-person-fill me-1"></i> Hôte : {{ $rdv->agent->nom_complet ?? $rdv->nom_hote ?? 'Non spécifié' }}
                        </span>
                    </div>

                    {{-- Horaires --}}
                    <div class="card bg-light border-0 rounded-4 mb-4">
                        <div class="card-body p-3">
                            <div class="row g-0">
                                <div class="col-6 border-end">
                                    <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem;">Heure prévue</small>
                                    <span class="fw-bold fs-5 text-dark">
                                        {{ is_string($rdv->heure_debut) ? substr($rdv->heure_debut, 0, 5) : ($rdv->heure_debut ? $rdv->heure_debut->format('H:i') : '--:--') }}
                                    </span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem;">Heure d'arrivée</small>
                                    <span class="fw-bold fs-5 text-success">{{ now()->format('H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Champs de saisie --}}
                    <div class="text-start">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Attribuer un badge (Obligatoire)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-upc-scan text-muted"></i></span>
                                <input type="text" name="badge_numero" class="form-control border-start-0 rounded-end-3" placeholder="Scanner ou saisir le n°" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Pièce d'identité présentée</label>
                            <select name="type_piece" class="form-select rounded-3 shadow-none">
                                <option value="">Choisir...</option>
                                <option value="CNI" {{ ($rdv->visiteur->type_piece ?? '') == 'CNI' ? 'selected' : '' }}>Carte d'Identité (CNI)</option>
                                <option value="Passeport" {{ ($rdv->visiteur->type_piece ?? '') == 'Passeport' ? 'selected' : '' }}>Passeport</option>
                                <option value="Permis" {{ ($rdv->visiteur->type_piece ?? '') == 'Permis' ? 'selected' : '' }}>Permis de conduire</option>
                            </select>
                        </div>
                        
                        <div class="form-check form-switch p-3 bg-light rounded-3 d-flex align-items-center">
                            <input class="form-check-input ms-0 me-3" type="checkbox" id="printBadge{{ $rdv->id }}" name="print_badge" checked style="cursor: pointer;">
                            <label class="form-check-label fw-bold text-dark" for="printBadge{{ $rdv->id }}" style="cursor: pointer;">
                                <i class="bi bi-printer-fill me-1 text-primary"></i> Imprimer le badge d'accès
                            </label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 bg-light rounded-bottom-4 p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                        <i class="bi bi-check-lg me-1"></i> Valider l'entrée
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>