<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reprogrammer la visite | FCPB 2026</title>
    
    <style>
        :root {
            --fcpb-green: #008751;
            --fcpb-green-dark: #006b40;
            --fcpb-white: #ffffff;
            --fcpb-gray: #f4f7f6;
            --fcpb-dark: #344767;
            --fcpb-danger: #d63939;
        }

        body { 
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; 
            background-color: var(--fcpb-gray); 
            margin: 0;
            display: flex; 
            align-items: center; 
            justify-content: center;
            min-height: 100vh;
            color: var(--fcpb-dark);
        }

        .container { width: 100%; padding: 20px; max-width: 500px; }

        .repro-card {
            background-color: var(--fcpb-white);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: none;
        }

        .header-section {
            background: linear-gradient(135deg, var(--fcpb-green) 0%, var(--fcpb-green-dark) 100%);
            color: white;
            padding: 30px 25px;
            text-align: center;
        }

        .fcpb-logo {
            max-width: 90px;
            background: white;
            padding: 8px;
            border-radius: 10px;
            margin-bottom: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .visitor-badge {
            background-color: rgba(255, 255, 255, 0.15);
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.9rem;
            display: inline-block;
            border: 1px solid rgba(255, 255, 255, 0.3);
            margin-top: 10px;
        }

        .card-body { padding: 30px; }

        .form-label { display: block; font-weight: 700; margin-bottom: 8px; font-size: 0.85rem; color: #555; text-transform: uppercase; }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border-radius: 10px;
            border: 2px solid #e9ecef;
            font-size: 1rem;
            margin-bottom: 5px;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--fcpb-green);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(0, 135, 81, 0.1);
        }

        /* Style spécifique pour le motif (ex: FAMILLE) */
        .motif-field {
            text-transform: uppercase;
            font-weight: 700;
            color: var(--fcpb-green);
            letter-spacing: 0.5px;
        }

        .info-horaire {
            font-size: 0.8rem;
            color: #444;
            background-color: #f8f9fa;
            padding: 12px;
            border-radius: 10px;
            border-left: 5px solid var(--fcpb-green);
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            font-weight: 800;
            border-radius: 12px;
            background-color: var(--fcpb-green);
            border: none;
            color: white;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.3s;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .btn-submit:hover { background-color: var(--fcpb-green-dark); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0, 135, 81, 0.3); }

        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #8898aa;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .alert-error {
            background-color: #fceaea;
            color: var(--fcpb-danger);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            border: 1px solid #f5c2c7;
        }
    </style>
</head>
<body>

<div class="container">
    
    @if($errors->any())
        <div class="alert-error">
            <ul style="margin:0; padding-left: 20px;">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="repro-card">
        <div class="header-section">
            <img src="{{ asset('img/logo-fcpb.png') }}" alt="Logo FCPB" class="fcpb-logo">
            <h2 style="margin:0; font-size: 1.3rem; letter-spacing: 1px;">REPROGRAMMATION</h2>
            <div class="visitor-badge">
                Visiteur : <strong>{{ strtoupper($rdv->visiteur->nom) }} {{ $rdv->visiteur->prenom }}</strong>
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('rendez_vous.validerReprogrammation', $rdv->id) }}" method="POST" id="reproForm">
                @csrf
                
                <div style="margin-bottom: 20px;">
                    <label for="nouvelle_date" class="form-label">1. Nouvelle Date</label>
                    <input type="date" id="nouvelle_date" name="nouvelle_date" 
                           class="form-control" 
                           value="{{ old('nouvelle_date', \Carbon\Carbon::parse($rdv->date_rdv)->format('Y-m-d')) }}" 
                           min="{{ date('Y-m-d') }}" required>
                    <small style="color: var(--fcpb-danger); font-size: 0.75rem; font-weight: 600;">
                        Lundi au Vendredi uniquement.
                    </small>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="nouvelle_heure" class="form-label">2. Nouvelle Heure</label>
                    <input type="time" id="nouvelle_heure" name="nouvelle_heure" 
                           class="form-control" 
                           value="{{ old('nouvelle_heure', \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i')) }}" required>
                    <div class="info-horaire">
                        <strong>Horaires d'ouverture FCPB :</strong><br>
                        • Service : 08h00 - 16h00<br>
                        • Pause : 12h30 - 13h30 (Indisponible)
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <label for="motif" class="form-label">3. Motif de la décision <span style="color: red;">*</span></label>
                    <input type="text" id="motif" name="motif" 
                           class="form-control motif-field" 
                           placeholder="Ex: FAMILLE, AGENT OCCUPÉ..." 
                           value="{{ old('motif') }}" 
                           required 
                           oninput="this.value = this.value.toUpperCase()">
                    <small style="color: #67748e; font-size: 0.75rem;">Ce motif sera visible sur le tableau de bord.</small>
                </div>

                <button type="submit" class="btn-submit">
                    Confirmer le changement
                </button>

                <a href="javascript:history.back()" class="btn-cancel">Annuler et retourner</a>
            </form>
        </div>
    </div>

    <div style="text-align: center; margin-top: 25px; font-size: 0.75rem; color: #adb5bd; line-height: 1.5;">
        <strong>FAÎTIÈRE DES CAISSES POPULAIRES DU BURKINA</strong><br>
        Système de Gestion des Flux Visiteurs © 2026
    </div>
</div>

<script>
    document.getElementById('reproForm').onsubmit = function(e) {
        const dateInput = document.getElementById('nouvelle_date').value;
        const heureVal = document.getElementById('nouvelle_heure').value;
        
        const dateVal = new Date(dateInput);
        const day = dateVal.getDay(); // 0=Dimanche, 6=Samedi

        // 1. Bloquer Week-end
        if(day === 6 || day === 0) {
            alert("ERREUR : Les bureaux de la FCPB sont fermés les samedis et dimanches.");
            e.preventDefault();
            return false;
        }

        // 2. Bloquer hors service (Avant 08h ou Après 16h)
        if(heureVal < "08:00" || heureVal > "16:00") {
            alert("ERREUR : Les rendez-vous ne sont autorisés qu'entre 08h00 et 16h00.");
            e.preventDefault();
            return false;
        }

        // 3. Bloquer pause déjeuner (12h30 - 13h30)
        if(heureVal >= "12:30" && heureVal < "13:30") {
            alert("ERREUR : Pause déjeuner entre 12h30 et 13h30. Veuillez choisir un autre créneau.");
            e.preventDefault();
            return false;
        }
        
        return true;
    };
</script>

</body>
</html>