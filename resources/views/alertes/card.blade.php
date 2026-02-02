@php
    /**
     * @var $type (danger|warning|info)
     * @var $motif (Texte affiché sur le badge supérieur)
     */
    $type = $type ?? 'danger';
    $motif = $motif ?? 'ALERTE';
    
    // Initialisation sécurisée des dates
    try {
        // On s'assure d'avoir un objet Carbon pour l'heure d'entrée
        $heureEntree = $visite->heure_entree instanceof \Carbon\Carbon 
            ? $visite->heure_entree 
            : \Carbon\Carbon::parse($visite->heure_entree);
            
        $dureePresence = $heureEntree->diffForHumans(now(), true);
    } catch (\Exception $e) {
        $heureEntree = now();
        $dureePresence = "Indéterminée";
    }
    
    // Icônes dynamiques selon la gravité
    $statusIcon = match($type) {
        'danger'  => 'bi-exclamation-octagon-fill',
        'warning' => 'bi-exclamation-triangle-fill',
        'info'    => 'bi-info-circle-fill',
        default   => 'bi-bell-fill'
    };
@endphp

<div class="card alerte-card mb-3 border-0 shadow-sm overflow-hidden animate__animated animate__fadeIn card-hover" 
     style="border-left: 5px solid var(--bs-{{ $type }}) !important; border-radius: 12px;">
    
    <div class="card-body p-3">
        <div class="d-flex align-items-center">
            
            {{-- 1. BLOC PHOTO / AVATAR --}}
            <div class="position-relative me-3">
                <div class="rounded-3 border shadow-sm bg-light d-flex align-items-center justify-content-center overflow-hidden" 
                     style="width: 65px; height: 65px; transition: all 0.2s; background: #f8f9fa;">
                    @if($visite->visiteur && $visite->visiteur->photo && Storage::disk('public')->exists($visite->visiteur->photo))
                        <img src="{{ asset('storage/' . $visite->visiteur->photo) }}" 
                             class="w-100 h-100" 
                             style="object-fit: cover; filter: {{ $type == 'danger' ? 'saturate(1.2) contrast(1.1)' : 'none' }};"
                             alt="Photo">
                    @else
                        <div class="text-center">
                            <i class="bi bi-person-bounding-box text-{{ $type }} opacity-50 fs-2"></i>
                        </div>
                    @endif
                </div>
                
                {{-- Badge flottant de statut --}}
                <span class="position-absolute top-0 start-0 badge rounded-pill bg-{{ $type }} shadow-sm animate__animated animate__pulse animate__infinite" 
                      style="transform: translate(-25%, -25%); font-size: 0.62rem; letter-spacing: 0.5px; z-index: 2; padding: 0.35em 0.65em;">
                    <i class="bi {{ $statusIcon }} me-1"></i> {{ strtoupper($motif) }}
                </span>
            </div>

            {{-- 2. INFORMATIONS VISITEUR --}}
            <div class="flex-grow-1 min-w-0">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="text-truncate">
                        <h6 class="fw-bold mb-0 text-dark text-truncate" style="font-size: 0.95rem;">
                            {{ $visite->visiteur->nom ?? 'Visiteur' }} {{ $visite->visiteur->prenom ?? '' }}
                        </h6>
                        <div class="text-muted small d-flex align-items-center mt-1">
                            <i class="bi bi-building me-1 text-primary" style="font-size: 0.75rem;"></i>
                            <span class="text-truncate">{{ $visite->service_visite ?? 'Service non spécifié' }}</span>
                        </div>
                    </div>
                    
                    {{-- Badge de dépassement (uniquement pour les retards) --}}
                    @if(isset($visite->retard_minutes) && $visite->retard_minutes > 0)
                        <div class="ms-2">
                            <span class="badge bg-{{ $type }}-subtle text-{{ $type }} border border-{{ $type }}-subtle fw-bolder animate__animated animate__flash animate__infinite animate__slower" 
                                  style="font-size: 0.7rem; padding: 0.4em 0.6em;">
                                +{{ $visite->retard_minutes }} min
                            </span>
                        </div>
                    @endif
                </div>

                {{-- TIMELINE RAPIDE --}}
                <div class="mt-2 d-flex align-items-center gap-3">
                    <div class="small text-secondary d-flex align-items-center">
                        <i class="bi bi-clock-history text-primary me-1"></i> 
                        <strong>{{ $heureEntree->format('H:i') }}</strong>
                    </div>
                    <div class="vr" style="height: 12px; opacity: 0.2;"></div>
                    <div class="small text-secondary d-flex align-items-center">
                        <i class="bi bi-hourglass-split text-{{ $type }} me-1"></i> 
                        {{ $dureePresence }}
                    </div>
                </div>
            </div>

            {{-- 3. ACTIONS LATÉRALES --}}
            <div class="ms-3 ps-3 border-start d-flex flex-column gap-2" style="min-width: 45px;">
                
                {{-- Formulaire pour Forcer la Sortie (Méthode PATCH) --}}
                <form action="{{ route('alertes.forcer-sortie', $visite->id) }}" method="POST" 
                      onsubmit="return confirm('Confirmer la sortie manuelle et la libération du badge ?');">
                    @csrf
                    @method('PATCH')
                    
                    <button type="submit" class="btn btn-{{ $type }} btn-sm rounded-3 shadow-sm w-100 p-1" title="Forcer la sortie">
                        <i class="bi bi-door-open-fill fs-6"></i>
                    </button>
                </form>

                {{-- Bouton Escalade (Ouvre la modal via JavaScript) --}}
                <button type="button" 
                        onclick="escaladerAlerte({{ $visite->id }})" 
                        class="btn btn-outline-warning btn-sm rounded-3 w-100 p-1 border-dashed" 
                        title="Transférer au superviseur">
                    <i class="bi bi-megaphone-fill fs-6"></i>
                </button>

                {{-- Bouton Appel --}}
                @if($visite->visiteur && $visite->visiteur->telephone)
                    <a href="tel:{{ $visite->visiteur->telephone }}" class="btn btn-outline-secondary btn-sm rounded-3 w-100 p-1" title="Appeler">
                        <i class="bi bi-telephone-fill fs-6"></i>
                    </a>
                @endif
            </div>

        </div>
    </div>
    
    {{-- 4. PIED DE CARTE --}}
    <div class="card-footer bg-light border-0 py-1 px-3 d-flex justify-content-between align-items-center" style="font-size: 0.65rem; opacity: 0.9;">
        <span class="text-muted text-truncate">
            <i class="bi bi-person-badge"></i> Hôte : <span class="fw-bold text-dark">{{ $visite->user->name ?? 'Système' }}</span>
        </span>
        <span class="badge bg-white text-dark fw-bold border border-secondary-subtle px-2 py-1 shadow-sm flex-shrink-0">
            BADGE : {{ $visite->numero_badge ?? 'N/A' }}
        </span>
    </div>
</div>