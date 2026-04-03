@extends('layouts.principal')

@section('title', 'Modifier l\'Alerte #' . $alerte->id)

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center">
                    <div class="icon-box bg-warning-subtle text-warning rounded-3 p-2 me-3">
                        <i class="bi bi-pencil-square fs-4"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">Modifier la Communication</h5>
                        <p class="text-muted small mb-0">Modification de l'alerte émise le {{ $alerte->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('alertes.update', $alerte->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase">Nature de l'intervention</label>
                                <select name="nature_intervention" class="form-select border-2" required>
                                    <option value="travaux" {{ $alerte->type == 'travaux' ? 'selected' : '' }}>🚧 Travaux de maintenance</option>
                                    <option value="maintenance" {{ $alerte->type == 'maintenance' ? 'selected' : '' }}>🛠️ Maintenance technique</option>
                                    <option value="exercice" {{ $alerte->type == 'exercice' ? 'selected' : '' }}>🔔 Exercice de sécurité (Test)</option>
                                    <option value="danger_modere" {{ $alerte->type == 'danger_modere' ? 'selected' : '' }}>⚠️ Vigilance (Situation inhabituelle)</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase">Périmètre concerné</label>
                                <select name="perimetre_concerne" id="select-perimetre" class="form-select border-2">
                                    <option value="global" {{ is_null($alerte->salle_id) ? 'selected' : '' }}>Ensemble du bâtiment (Global)</option>
                                    @foreach($salles as $salle)
                                        <option value="{{ $salle->id }}" {{ $alerte->salle_id == $salle->id ? 'selected' : '' }}>
                                            📍 {{ $salle->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase">Objet du message</label>
                                <input type="text" name="objet_message" class="form-control border-2" value="{{ old('objet_message', $alerte->titre) }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase">Détails et instructions</label>
                                <textarea name="details" class="form-control border-2" rows="4" required>{{ old('details', $alerte->message) }}</textarea>
                            </div>

                            <div class="col-12 d-flex justify-content-between mt-4">
                                <a href="{{ route('alertes.index') }}" class="btn btn-light px-4 rounded-pill">Annuler</a>
                                <button type="submit" class="btn btn-success px-5 fw-bold shadow-sm rounded-pill">
                                    <i class="bi bi-save me-2"></i> Enregistrer les modifications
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