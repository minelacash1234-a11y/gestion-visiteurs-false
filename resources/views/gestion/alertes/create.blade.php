@extends('layouts.principal')

@section('title', 'Diffuser une Vigilance')

@section('contenu')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Affichage des erreurs globales de validation --}}
            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-primary-subtle text-primary rounded-3 p-2 me-3">
                            <i class="bi bi-megaphone-fill fs-4"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Communication de Sécurité - FCPB</h5>
                            <p class="text-muted small mb-0">Informez le personnel sans provoquer de panique inutile.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    {{-- Utilisation de la route correcte définie dans web.php --}}
                    <form action="{{ route('alertes.envoyer') }}" method="POST">
                        @csrf
                        
                        <div class="row g-4">
                            {{-- Nature de l'intervention --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nature de l'intervention</label>
                                <select name="nature_intervention" class="form-select border-2 @error('nature_intervention') is-invalid @enderror" required>
                                    <option value="" disabled selected>Choisir une option...</option>
                                    <option value="travaux" {{ old('nature_intervention') == 'travaux' ? 'selected' : '' }}>🚧 Travaux de maintenance</option>
                                    <option value="maintenance" {{ old('nature_intervention') == 'maintenance' ? 'selected' : '' }}>🛠️ Maintenance technique</option>
                                    <option value="exercice" {{ old('nature_intervention') == 'exercice' ? 'selected' : '' }}>🔔 Exercice de sécurité (Test)</option>
                                    <option value="danger_modere" {{ old('nature_intervention') == 'danger_modere' ? 'selected' : '' }}>⚠️ Vigilance (Situation inhabituelle)</option>
                                </select>
                                @error('nature_intervention') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Périmètre / Salle --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Périmètre concerné</label>
                                <select name="perimetre_concerne" class="form-select border-2">
                                    <option value="Ensemble du bâtiment (FCPB Global)">Ensemble du bâtiment (FCPB Global)</option>
                                    @foreach($salles as $salle)
                                        <option value="{{ $salle->nom }}" {{ old('perimetre_concerne') == $salle->nom ? 'selected' : '' }}>{{ $salle->nom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Objet du message --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Objet du message</label>
                                <input type="text" name="objet_message" class="form-control border-2 @error('objet_message') is-invalid @enderror" 
                                       value="{{ old('objet_message') }}" placeholder="Ex: Maintenance de la climatisation - Étage 2" required>
                                @error('objet_message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Détails --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Détails et instructions</label>
                                <textarea name="details" class="form-control border-2 @error('details') is-invalid @enderror" rows="5" 
                                          placeholder="Ex: Des techniciens interviendront entre 14h et 16h..." required>{{ old('details') }}</textarea>
                                @error('details') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Option Notification Email --}}
                            <div class="col-12">
                                <div class="p-3 bg-light rounded-3 border">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" name="notifier_email" id="emailSwitch" value="1" {{ old('notifier_email', '1') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="emailSwitch">
                                            Notifier tous les agents par Email immédiatement
                                        </label>
                                        <div class="form-text">Zio, Sonde et les autres recevront un email officiel.</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Boutons --}}
                            <div class="col-12 d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('alertes.index') }}" class="btn btn-link text-decoration-none text-muted">
                                    <i class="bi bi-arrow-left me-1"></i> Retour au journal
                                </a>
                                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow">
                                    <i class="bi bi-send-fill me-2"></i> Diffuser la notification
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection