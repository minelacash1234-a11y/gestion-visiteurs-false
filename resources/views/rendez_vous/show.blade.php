@extends('layouts.principal')

@section('content')
<div class="container-fluid py-4">
    {{-- 1. En-tête avec Actions Principales --}}
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Détails du Rendez-vous</h1>
            <p class="text-muted small">
                Référence : <span class="badge bg-white text-dark border shadow-sm">#RDV-{{ str_pad($rdv->id, 5, '0', STR_PAD_LEFT) }}</span>
            </p>
        </div>
        <div class="col-md-4 text-md-end gap-2 d-flex justify-content-md-end">
            <a href="{{ route('rendez_vous.index') }}" class="btn btn-light rounded-pill px-3 shadow-sm border">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
            {{-- Le badge ne s'imprime que si confirmé ou en cours --}}
            @if(in_array($rdv->statut, ['confirme', 'en_cours', 'reprogramme']))
                <a href="{{ route('rendez_vous.print', $rdv->id) }}" class="btn btn-primary rounded-pill px-3 shadow-sm" target="_blank">
                    <i class="bi bi-printer me-1"></i> Imprimer Badge
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        {{-- 2. Colonne Gauche : Profil Visiteur & QR --}}
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body py-4">
                    <div class="text-center mb-3">
                        @if($rdv->visiteur && $rdv->visiteur->photo)
                            <img src="{{ asset('storage/' . $rdv->visiteur->photo) }}" class="rounded-circle shadow-sm border" style="width: 120px; height: 120px; object-fit: cover; border-width: 4px !important;">
                        @else
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center shadow-sm border" style="width: 120px; height: 120px; border-width: 4px !important;">
                                <span class="fs-1 fw-bold text-secondary">{{ strtoupper(substr($rdv->visiteur->nom ?? 'V', 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>
                    <h5 class="fw-bold text-primary text-center mb-1">
                        {{ strtoupper($rdv->visiteur->nom ?? 'Visiteur') }} {{ $rdv->visiteur->prenom ?? '' }}
                    </h5>
                    <p class="text-center text-muted small mb-4">{{ $rdv->visiteur->societe ?? 'Visiteur Individuel' }}</p>
                    
                    <div class="list-group list-group-flush small">
                        <div class="list-group-item d-flex justify-content-between border-0 px-0">
                            <span class="text-muted">Téléphone</span>
                            <span class="fw-bold text-dark">{{ $rdv->visiteur->telephone ?? 'N/A' }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between border-0 px-0">
                            <span class="text-muted">Type de pièce</span>
                            <span class="fw-bold text-dark">{{ $rdv->visiteur->type_piece ?? 'N/A' }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between border-0 px-0">
                            <span class="text-muted">N° de pièce</span>
                            <span class="fw-bold text-dark">{{ $rdv->visiteur->numero_piece ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($rdv->qr_code_path)
            <div class="card border-0 shadow-sm rounded-4 text-center p-4">
                <h6 class="small fw-bold text-uppercase text-muted mb-3">QR Code d'accès</h6>
                <div class="bg-light p-3 rounded-4 mb-3 d-inline-block mx-auto">
                    <img src="{{ asset('storage/' . $rdv->qr_code_path) }}" alt="QR Code" class="img-fluid" style="max-width: 140px;">
                </div>
                <p class="mb-0 fw-bold text-primary">Badge N°: {{ $rdv->badge_numero ?? 'Non assigné' }}</p>
            </div>
            @endif
        </div>

        {{-- 3. Colonne Droite : Détails Visite & Statut --}}
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom border-light">
                    <h6 class="m-0 fw-bold text-dark"><i class="bi bi-info-circle me-2 text-primary"></i>Informations sur la visite</h6>
                    
                    <div class="text-end">
                        <span class="badge rounded-pill px-3 py-2 shadow-sm
                            @if($rdv->statut == 'en_attente') bg-warning text-dark 
                            @elseif($rdv->statut == 'confirme') bg-info 
                            @elseif($rdv->statut == 'en_cours') bg-success 
                            @elseif($rdv->statut == 'termine') bg-secondary 
                            @elseif($rdv->statut == 'reprogramme') bg-success text-white
                            @else bg-danger @endif">
                            {{ strtoupper(str_replace('_', ' ', $rdv->statut)) }}
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted small fw-bold text-uppercase">Objet :</div>
                        <div class="col-sm-8 fw-bold text-dark fs-5">{{ $rdv->objet }}</div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted small fw-bold text-uppercase">Hôte à rencontrer :</div>
                        <div class="col-sm-8">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                                    <i class="bi bi-person-workspace text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $rdv->nom_hote ?? 'Non spécifié' }}</div>
                                    <div class="small text-muted">{{ $rdv->email_hote }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted small fw-bold text-uppercase">Planifié pour le :</div>
                        <div class="col-sm-8 d-flex gap-4">
                            <span>
                                <i class="bi bi-calendar3 text-primary me-2"></i>
                                <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($rdv->date_rendez_vous)->format('d/m/Y') }}</span>
                            </span>
                            <span>
                                <i class="bi bi-clock text-primary me-2"></i>
                                <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i') }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted small fw-bold text-uppercase">Lieu :</div>
                        <div class="col-sm-8 text-dark fw-bold">
                            <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                            {{ $rdv->lieu ?? $rdv->batiment ?? 'Non spécifié' }} 
                            @if($rdv->salle_bureau || $rdv->salle)
                                <span class="text-muted mx-2">|</span> 
                                <span class="badge bg-light text-dark border fw-bold">
                                    Bureau/Salle: {{ $rdv->salle_bureau ?? $rdv->salle }}
                                </span>
                            @endif
                        </div>
                    </div>

                    @if($rdv->notes)
                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted small fw-bold text-uppercase">Notes :</div>
                        <div class="col-sm-8 p-3 bg-light rounded-3 text-muted fst-italic small">
                            {{ $rdv->notes }}
                        </div>
                    </div>
                    @endif

                    <hr class="my-4 opacity-25">

                    <div class="d-flex flex-wrap gap-4 small text-muted">
                        <div>1. Créé le : <span class="fw-bold text-dark">{{ $rdv->created_at->format('d/m/Y H:i') }}</span></div>
                        @if($rdv->date_entree)
                            <div><i class="bi bi-box-arrow-in-right text-success me-1"></i> Entrée : <span class="fw-bold text-success">{{ \Carbon\Carbon::parse($rdv->date_entree)->format('d/m/Y H:i') }}</span></div>
                        @endif
                        @if($rdv->date_sortie)
                            <div><i class="bi bi-box-arrow-left text-danger me-1"></i> Sortie : <span class="fw-bold text-danger">{{ \Carbon\Carbon::parse($rdv->date_sortie)->format('d/m/Y H:i') }}</span></div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 4. ACTIONS DYNAMIQUES (CHECK-IN / CHECK-OUT) --}}
            @if(in_array($rdv->statut, ['confirme', 'reprogramme']))
                <div class="card border-0 shadow-sm rounded-4 bg-success text-white overflow-hidden">
                    <div class="card-body p-4">
                        <form action="{{ route('rendez_vous.checkin', $rdv->id) }}" method="POST">
                            @csrf
                            <div class="row align-items-center">
                                <div class="col-md-7 mb-3 mb-md-0">
                                    <h5 class="fw-bold mb-1"><i class="bi bi-shield-check me-2"></i>Valider l'arrivée</h5>
                                    <p class="small mb-0 opacity-75">Assignez un badge physique pour autoriser l'accès.</p>
                                </div>
                                <div class="col-md-5">
                                    <div class="input-group">
                                        <select name="badge_id" class="form-select border-0 shadow-none" style="border-radius: 50px 0 0 50px !important;" required>
                                            <option value="">Choisir Badge...</option>
                                            @foreach(\App\Models\Badge::where('statut', 'disponible')->get() as $badge)
                                                <option value="{{ $badge->id }}">{{ $badge->code_badge }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-dark px-4 fw-bold" type="submit" style="border-radius: 0 50px 50px 0 !important;">
                                            ENTRÉE
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @elseif($rdv->statut == 'en_cours')
                <div class="card border-0 shadow-sm rounded-4 bg-danger text-white">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-2"><i class="bi bi-door-open me-2"></i>Visiteur actuellement sur site</h5>
                        <p class="small mb-3 opacity-75">Badge utilisé : <span class="badge bg-white text-danger fw-bold">{{ $rdv->badge_numero ?? 'N/A' }}</span></p>
                        <form action="{{ route('rendez_vous.checkout', $rdv->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-light rounded-pill fw-bold text-danger px-5 shadow-sm">
                                <i class="bi bi-box-arrow-left me-2"></i>ENREGISTRER LA SORTIE
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection