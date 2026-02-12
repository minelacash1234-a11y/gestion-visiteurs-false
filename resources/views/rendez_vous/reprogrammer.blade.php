<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reprogrammer la visite | FCPB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --fcpb-green: #008751; /* Vert officiel FCPB */
            --fcpb-white: #ffffff;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f4f7f6; 
            display: flex; 
            align-items: center; 
            min-height: 100vh;
        }

        .repro-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background-color: var(--fcpb-white);
        }

        /* En-tête avec dégradé vert FCPB */
        .header-section {
            background: linear-gradient(135deg, var(--fcpb-green) 0%, #006b40 100%);
            color: white;
            padding: 25px 20px;
            text-align: center;
        }

        /* Logo FCPB optimisé */
        .fcpb-logo {
            max-width: 90px;
            height: auto;
            margin-bottom: 12px;
            background: white;
            padding: 8px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .visitor-badge {
            background-color: rgba(255, 255, 255, 0.2);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            display: inline-block;
            margin-top: 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Bouton Vert FCPB */
        .btn-submit {
            padding: 14px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
            background-color: var(--fcpb-green);
            border: none;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-submit:hover {
            background-color: #006b40;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 135, 81, 0.3);
            color: white;
        }

        .form-label {
            font-weight: 600;
            color: #344767;
            font-size: 0.9rem;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #d2d6da;
        }

        .form-control:focus {
            border-color: var(--fcpb-green);
            box-shadow: 0 0 0 2px rgba(0, 135, 81, 0.1);
        }

        .info-horaire {
            font-size: 0.8rem;
            color: #67748e;
            background-color: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            margin-top: 5px;
            border-left: 4px solid var(--fcpb-green);
        }

        .alert-weekend {
            font-size: 0.75rem;
            color: #d63939;
            margin-top: 5px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-5">
            
            {{-- Alertes Laravel --}}
            @if($errors->any() || session('error'))
                <div class="alert alert-danger shadow-sm border-0 mb-3">
                    <ul class="mb-0 small">
                        @if(session('error')) <li>{{ session('error') }}</li> @endif
                        @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <div class="card repro-card">
                <div class="header-section">
                    {{-- 1. Logo FCPB avec le chemin corrigé --}}
                    <img src="{{ asset('img/logo-fcpb.png') }}" alt="Logo FCPB" class="fcpb-logo">
                    
                    <h2 class="h5 mb-0 fw-bold">Reprogrammer la Visite</h2>
                    <div class="visitor-badge">
                        Visiteur : <strong>{{ $rendez_vous->visiteur->nom }} {{ $rendez_vous->visiteur->prenom }}</strong>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    <p class="text-muted text-center mb-4 small">
                        Veuillez choisir un nouveau créneau selon les horaires de la FCPB.
                    </p>

                    <form action="{{ route('rendez_vous.validerReprogrammation', $rendez_vous->id) }}" method="POST" id="reproForm">
                        @csrf
                        
                        {{-- 1. Champ Date --}}
                        <div class="mb-3">
                            <label for="nouvelle_date" class="form-label">Nouvelle Date</label>
                            <input type="date" id="nouvelle_date" name="nouvelle_date" 
                                   class="form-control" 
                                   value="{{ old('nouvelle_date', \Carbon\Carbon::parse($rendez_vous->date_rendez_vous)->format('Y-m-d')) }}" 
                                   min="{{ date('Y-m-d') }}" required>
                            <div class="alert-weekend">
                                <i class="bi bi-info-circle"></i> Personne n'est au travail les samedis et dimanches.
                            </div>
                        </div>

                        {{-- 2. Champ Heure --}}
                        <div class="mb-3">
                            <label for="nouvelle_heure" class="form-label">Nouvelle Heure</label>
                            <input type="time" id="nouvelle_heure" name="nouvelle_heure" 
                                   class="form-control" 
                                   value="{{ old('nouvelle_heure', substr($rendez_vous->heure_debut, 0, 5)) }}" required>
                            <div class="info-horaire">
                                1. Matin : 08h00 - 12h30<br>
                                2. Après-midi : 13h30 - 16h00
                            </div>
                        </div>

                        {{-- 3. Champ Motif --}}
                        <div class="mb-4">
                            <label for="motif" class="form-label">Motif du report (optionnel)</label>
                            <textarea id="motif" name="motif" class="form-control" rows="2" 
                                      placeholder="Ex: Indisponibilité de l'agent...">{{ old('motif') }}</textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-submit shadow-sm">
                                <i class="bi bi-check2-circle me-2"></i>CONFIRMER LA REPROGRAMMATION
                            </button>
                            <a href="javascript:history.back()" class="btn btn-link text-decoration-none text-muted small mt-1">
                                <i class="bi bi-x-circle me-1"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="text-muted" style="font-size: 0.8rem;">
                    <strong>FCPB Système Sécurisé</strong><br>
                    Référence : <span class="badge bg-secondary">#{{ $rendez_vous->id }}</span>
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.getElementById('reproForm').onsubmit = function(e) {
        const dateInput = document.getElementById('nouvelle_date').value;
        const heureVal = document.getElementById('nouvelle_heure').value;
        
        if(!dateInput || !heureVal) return;

        const dateVal = new Date(dateInput);
        const day = dateVal.getDay();

        // 1. Bloquer Samedi (6) et Dimanche (0)
        if(day === 6 || day === 0) {
            alert("Impossible : personne n'est au travail les samedis et dimanches.");
            e.preventDefault();
            return false;
        }

        // 2. Bloquer avant 8h ou après 16h
        if(heureVal < "08:00" || heureVal >= "16:00") {
            alert("L'établissement est fermé entre 16h00 et 08h00.");
            e.preventDefault();
            return false;
        }

        // 3. Bloquer pause déjeuner (12h30 - 13h30)
        if(heureVal >= "12:30" && heureVal < "13:30") {
            alert("On ne peut pas prendre de rendez-vous entre 12h30 et 13h30 car personne n'est au travail (pause déjeuner).");
            e.preventDefault();
            return false;
        }
    };
</script>

</body>
</html>