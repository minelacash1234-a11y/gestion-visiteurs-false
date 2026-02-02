@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    {{-- En-tête --}}
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Détails du Rendez-vous</h1>
            <p class="text-muted small">Référence : <span class="badge bg-white text-dark border shadow-sm">#RDV-{{ str_pad($rdv->id, 5, '0', STR_PAD_LEFT) }}</span></p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('rendez_vous.index') }}" class="btn btn-light rounded-pill px-3 shadow-sm border">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
            {{-- Le badge n'est imprimable que si le RDV est confirmé, en cours ou terminé --}}
            @if(in_array($rdv->statut, ['confirme', 'en_cours', 'termine']))
                <a href="{{ route('rendez_vous.print', $rdv->id) }}" class="btn btn-primary rounded-pill px-3 shadow-sm" target="_blank">
                    <i class="bi bi-printer"></i> Imprimer Badge
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        {{-- Colonne Gauche : Profil Visiteur & Badge --}}
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4 py-2">
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if($rdv->visiteur && $rdv->visiteur->photo)
                            <img src="{{ asset('storage/' . $rdv->visiteur->photo) }}" class="rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #f8f9fc;">
                        @else
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 120px; height: 120px; border: 4px solid #fff;">
                                <span class="fs-1 fw-bold text-secondary">{{ strtoupper(substr($rdv->visiteur->nom ?? 'V', 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>
                    <h5 class="fw-bold text-primary text-center mb-1">
                        {{ strtoupper($rdv->visiteur->nom ?? 'Visiteur') }} {{ $rdv->visiteur->prenom ?? '' }}
                    </h5>
                    <p class="text-center text-muted small">{{ $rdv->visiteur->entreprise ?? 'Visiteur Individuel' }}</p>
                    
                    <div class="list-group list-group-flush mt-4 small">
                        <div class="list-group-item d-flex justify-content-between border-0 px-0">
                            <span class="text-muted">Téléphone</span>
                            <span class="fw-bold">{{ $rdv->visiteur->telephone ?? 'N/A' }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between border-0 px-0">
                            <span class="text-muted">Type de pièce</span>
                            <span class="fw-bold">{{ $rdv->visiteur->type_piece ?? 'N/A' }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between border-0 px-0">
                            <span class="text-muted">N° de pièce</span>
                            <span class="fw-bold">{{ $rdv->visiteur->numero_piece ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Aperçu du QR Code (Si généré) --}}
            @if($rdv->qr_code_path)
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <h6 class="small fw-bold text-uppercase text-muted mb-3">QR Code du Badge</h6>
                <div class="bg-light p-3 rounded-3 mb-2">
                    <img src="{{ asset('storage/' . $rdv->qr_code_path) }}" alt="QR Code" class="img-fluid" style="max-width: 150px;">
                </div>
                <p class="mb-0 fw-bold text-primary">{{ $rdv->badge_numero }}</p>
            </div>
            @endif
        </div>

        {{-- Colonne Droite : Détails Visite --}}
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom border-light">
                    <h6 class="m-0 fw-bold text-dark">Informations sur la visite</h6>
                    <span class="badge rounded-pill 
                        @if($rdv->statut == 'en_attente') bg-warning 
                        @elseif($rdv->statut == 'confirme') bg-info 
                        @elseif($rdv->statut == 'en_cours') bg-success 
                        @elseif($rdv->statut == 'termine') bg-secondary 
                        @else bg-danger @endif px-3">
                        {{ ucfirst(str_replace('_', ' ', $rdv->statut)) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted small fw-bold text-uppercase">Objet :</div>
                        <div class="col-sm-8 fw-bold text-dark">{{ $rdv->objet }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted small fw-bold text-uppercase">Hôte à rencontrer :</div>
                        <div class="col-sm-8">
                            <i class="bi bi-person-workspace text-primary me-2"></i>
                            <span class="fw-bold text-dark">{{ $rdv->nom_hote ?? 'Non spécifié' }}</span>
                            <div class="small text-muted">{{ $rdv->email_hote }}</div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted small fw-bold text-uppercase">Planifié le :</div>
                        <div class="col-sm-8">
                            <span class="me-3">
                                <i class="bi bi-calendar3 text-primary me-2"></i>
                                {{ \Carbon\Carbon::parse($rdv->date_prevue)->format('d/m/Y') }}
                            </span>
                            <span>
                                <i class="bi bi-clock text-primary me-2"></i>
                                {{ substr($rdv->heure_debut, 0, 5) }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted small fw-bold text-uppercase">Lieu :</div>
                        <div class="col-sm-8 text-dark">
                            <i class="bi bi-geo-alt text-danger me-2"></i>
                            {{ $rdv->batiment }} {{ $rdv->salle_bureau ? '— Bureau: '.$rdv->salle_bureau : '' }}
                        </div>
                    </div>

                    @if($rdv->notes)
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted small fw-bold text-uppercase">Notes :</div>
                        <div class="col-sm-8 text-muted italic small">{{ $rdv->notes }}</div>
                    </div>
                    @endif

                    <hr class="opacity-25">

                    <div class="d-flex flex-wrap gap-4 small text-muted">
                        <div>Enregistré le : <span class="fw-bold text-dark">{{ $rdv->created_at->format('d/m/Y H:i') }}</span></div>
                        @if($rdv->date_entree)
                            <div>Entrée : <span class="fw-bold text-success">{{ \Carbon\Carbon::parse($rdv->date_entree)->format('d/m/Y H:i') }}</span></div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ACTIONS DYNAMIQUES --}}
            @if($rdv->statut == 'confirme')
                {{-- Bloc Check-in (Entrée) --}}
                <div class="card border-0 shadow-sm rounded-4 bg-success text-white">
                    <div class="card-body p-4">
                        <form action="{{ route('rendez_vous.checkin', $rdv->id) }}" method="POST">
                            @csrf
                            <div class="row align-items-center">
                                <div class="col-md-7">
                                    <h5 class="fw-bold mb-1"><i class="bi bi-shield-check me-2"></i>Valider l'arrivée</h5>
                                    <p class="small mb-md-0 opacity-75">Attribuez un badge pour générer le QR Code.</p>
                                </div>
                                <div class="col-md-5">
                                    <div class="input-group">
                                        <input type="text" name="badge_numero" class="form-control rounded-start-pill border-0" placeholder="N° Badge" required>
                                        <button class="btn btn-dark rounded-end-pill px-4" type="submit">Valider</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @elseif($rdv->statut == 'en_cours')
                {{-- Bloc Check-out (Sortie) --}}
                <div class="card border-0 shadow-sm rounded-4 bg-danger text-white">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-2"><i class="bi bi-door-open me-2"></i>Visiteur actuellement sur site</h5>
                        <p class="small mb-3">Badge attribué : <strong>{{ $rdv->badge_numero }}</strong></p>
                        <form action="{{ route('rendez_vous.checkout', $rdv->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-light rounded-pill fw-bold text-danger px-5 shadow-sm">
                                Enregistrer la Sortie
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection