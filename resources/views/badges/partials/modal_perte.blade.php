<div class="modal fade" id="modalPerteBadge" tabindex="-1" aria-labelledby="modalPerteBadgeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            
            {{-- En-tête stylisée --}}
            <div class="modal-header bg-danger text-white border-0 p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3">
                        <i class="bi bi-shield-exclamation fs-3"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-black mb-0" id="modalPerteBadgeLabel">Signalement de Perte</h5>
                        <small class="opacity-75 text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Gestion de la Sécurité des Accès</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('badges.store_perte') }}" method="POST">
                @csrf
                <div class="modal-body p-4 bg-light">
                    
                    {{-- Alert Info : Rappel des horaires selon vos contraintes --}}
                    <div class="alert bg-white border-start border-danger border-4 shadow-sm mb-4">
                        <div class="d-flex">
                            <i class="bi bi-clock-history text-danger me-3 fs-4"></i>
                            <div>
                                <h6 class="fw-bold text-dark mb-1 small">Disponibilité du Service</h6>
                                <p class="text-muted small mb-0">
                                    Traitement : 08h00 - 12h30 | 13h30 - 16h00.<br>
                                    <span class="text-danger fw-bold">Indisponible les week-ends.</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        {{-- Sélection du Badge --}}
                        <div class="col-12">
                            <label class="form-label small fw-black text-dark text-uppercase">Badge à invalider *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-secondary-subtle"><i class="bi bi-upc-scan text-muted"></i></span>
                                <select name="badge_id" class="form-select border-secondary-subtle fw-medium" required>
                                    <option value="" selected disabled>Choisir un badge dans le stock...</option>
                                    @forelse($badges->where('statut', '!=', 'PERDU') as $badge)
                                        <option value="{{ $badge->id }}">
                                            {{ $badge->code_badge }} — [ {{ $badge->type }} ]
                                        </option>
                                    @empty
                                        <option disabled>Aucun badge disponible</option>
                                    @endforelse
                                </select>
                            </div>
                        </div>

                        {{-- Date du constat --}}
                        <div class="col-12">
                            <label class="form-label small fw-black text-dark text-uppercase">Date du constat *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-secondary-subtle"><i class="bi bi-calendar-check text-muted"></i></span>
                                <input type="date" name="date_perte" class="form-control border-secondary-subtle fw-medium" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        {{-- Commentaire / Justification --}}
                        <div class="col-12">
                            <label class="form-label small fw-black text-dark text-uppercase">Circonstances / Observations</label>
                            <textarea name="commentaire" class="form-control border-secondary-subtle fw-medium" rows="4" placeholder="Décrivez comment le badge a été perdu ou endommagé..."></textarea>
                            <div class="form-text text-muted" style="font-size: 0.75rem;">
                                <i class="bi bi-info-circle me-1"></i> Cette action marquera le badge comme <span class="text-danger fw-bold">"PERDU"</span> et le retirera des badges utilisables.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pied de modale --}}
                <div class="modal-footer bg-white border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold text-muted" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-check-circle me-2"></i>Confirmer l'Invalidation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Styles spécifiques pour le look Pro */
    #modalPerteBadge .form-control:focus, 
    #modalPerteBadge .form-select:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.1);
    }
    
    #modalPerteBadge .fw-black {
        font-weight: 900 !important;
    }

    #modalPerteBadge .input-group-text {
        border-right: none;
    }

    #modalPerteBadge .form-control, 
    #modalPerteBadge .form-select {
        border-left: none;
    }
</style>