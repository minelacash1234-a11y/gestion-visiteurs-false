<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refus de Visite | FCPB 2026</title>
    <style>
        /* RESET & BASE */
        :root { 
            --fcpb-green: #2d8a42; 
            --fcpb-red: #dc3545; 
            --fcpb-gray: #f4f7f9; 
            --fcpb-dark: #1a1a1a;
            --fcpb-white: #ffffff;
        }
        
        * { box-sizing: border-box; }
        body { 
            background-color: var(--fcpb-gray); 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            margin: 0;
            display: flex; 
            align-items: center; 
            justify-content: center;
            min-height: 100vh;
            color: var(--fcpb-dark);
        }

        .container { width: 100%; padding: 20px; max-width: 480px; }

        /* CARD DESIGN */
        .card { 
            background: var(--fcpb-white);
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.08); 
            overflow: hidden; 
            border: none;
        }

        .card-header { 
            background: var(--fcpb-red); 
            color: white; 
            padding: 35px 20px; 
            text-align: center; 
        }

        /* ICON BOX */
        .icon-box { 
            background: rgba(255, 255, 255, 0.2);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        .icon-box svg { width: 40px; height: 40px; fill: white; }

        .card-header h4 { 
            margin: 0; 
            text-transform: uppercase; 
            letter-spacing: 1.5px;
            font-size: 1.1rem;
            font-weight: 800;
        }

        .card-body { padding: 30px; }

        /* VISITOR INFO */
        .visitor-info { 
            background: #fff8f8; 
            border: 1px dashed #f5c2c7; 
            border-radius: 12px; 
            padding: 20px; 
            margin-bottom: 25px; 
            text-align: center;
        }
        .visitor-label { 
            display: block; 
            font-size: 0.7rem; 
            color: #842029; 
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }
        .visitor-name { 
            font-size: 1.2rem; 
            font-weight: 700; 
            color: var(--fcpb-dark); 
        }

        /* FORM ELEMENTS */
        .form-group { margin-bottom: 25px; }
        .form-label { 
            display: block; 
            font-weight: 700; 
            margin-bottom: 10px; 
            font-size: 0.9rem;
            color: #444;
        }
        .form-control {
            width: 100%;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
            resize: none;
            background-color: #f8f9fa;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--fcpb-red);
            background-color: var(--fcpb-white);
            box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
        }
        
        /* Styliser le texte saisi en majuscules pour les motifs courts comme FAMILLE */
        .form-control.motif-input {
            text-transform: uppercase;
            font-weight: 600;
            color: var(--fcpb-red);
        }

        .invalid-feedback { color: var(--fcpb-red); font-size: 0.8rem; margin-top: 8px; font-weight: 600; }

        .form-text { 
            color: #6c757d; 
            font-size: 0.75rem; 
            margin-top: 10px; 
            line-height: 1.5;
            font-style: italic;
        }

        /* BUTTONS */
        .btn-confirm { 
            width: 100%;
            background: var(--fcpb-red); 
            color: white; 
            border-radius: 12px; 
            padding: 16px; 
            font-weight: 800; 
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.2);
        }
        .btn-confirm:hover { 
            background: #b02a37; 
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(220, 53, 69, 0.3);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .btn-back:hover { color: var(--fcpb-dark); }

        .footer-text { 
            font-size: 0.75rem; 
            color: #adb5bd; 
            text-align: center; 
            margin-top: 30px; 
            line-height: 1.6;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header">
            <div class="icon-box">
                <svg viewBox="0 0 24 24">
                    <path d="M12,2C6.47,2,2,6.47,2,12s4.47,10,10,10s10-4.47,10-10S17.53,2,12,2z M15.71,14.29c0.39,0.39,0.39,1.02,0,1.41 c-0.39,0.39-1.02,0.39-1.41,0L12,13.41l-2.29,2.29c-0.39,0.39-1.02,0.39-1.41,0c-0.39-0.39-0.39-1.02,0-1.41L10.59,12l-2.29-2.29 c-0.39-0.39-0.39-1.02,0-1.41c0.39-0.39,1.02-0.39,1.41,0L12,10.59l2.29-2.29c0.39-0.39,1.02-0.39,1.41,0 c0.39,0.39,0.39,1.02,0,1.41L13.41,12L15.71,14.29z"/>
                </svg>
            </div>
            <h4>Refus de Rendez-vous</h4>
        </div>
        
        <div class="card-body">
            <div class="visitor-info">
                <span class="visitor-label">Visiteur à notifier</span>
                <span class="visitor-name">
                    <strong>{{ strtoupper($rdv->visiteur->nom) }}</strong> {{ $rdv->visiteur->prenom }}
                </span>
            </div>

            <form action="{{ route('rendez_vous.validerRefus', $rdv->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="motif" class="form-label">MOTIF DU REFUS <span style="color: var(--fcpb-red);">*</span></label>
                    <textarea 
                        name="motif" 
                        id="motif" 
                        class="form-control motif-input @error('motif') is-invalid @enderror" 
                        rows="3" 
                        placeholder="Ex: FAMILLE, AGENT INDISPONIBLE..."
                        required
                        oninput="this.value = this.value.toUpperCase()"
                    >{{ old('motif') }}</textarea>
                    
                    @error('motif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    
                    <div class="form-text">
                        Ce motif sera enregistré dans le système et envoyé au visiteur.
                    </div>
                </div>

                <button type="submit" class="btn-confirm">
                    Confirmer le refus
                </button>
                
                <a href="javascript:history.back()" class="btn-back">
                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 5px;">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Annuler l'action
                </a>
            </form>
        </div>
    </div>
    
    <div class="footer-text">
        <strong>FAÎTIÈRE DES CAISSES POPULAIRES DU BURKINA</strong><br>
        © 2026 | Direction de la Sécurité
    </div>
</div>

</body>
</html>