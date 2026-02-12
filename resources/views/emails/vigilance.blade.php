<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification de Vigilance FCPB</title>
    <style>
        body { font-family: 'Segoe UI', Helvetica, Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f7fe; color: #333333; }
        .email-container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e1e4e8; }
        
        /* En-tête dynamique */
        .header { padding: 30px; text-align: center; color: #ffffff; }
        /* Classes basées sur la nature de l'intervention */
        .travaux { background-color: #2d8a42 !important; } 
        .danger_modere { background-color: #d9534f !important; } 
        .maintenance { background-color: #0275d8 !important; } 
        .exercice { background-color: #f0ad4e !important; }

        .header h1 { margin: 0; font-size: 22px; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; }
        
        .content { padding: 30px; line-height: 1.6; }
        .subject-box { background-color: #f8f9fa; border-left: 4px solid #2d8a42; padding: 15px; margin-bottom: 25px; }
        .subject-box h2 { margin: 5px 0 0 0; font-size: 18px; color: #2c3e50; }
        
        .instruction-card { background-color: #fff9db; border: 1px solid #ffe066; border-radius: 6px; padding: 20px; margin: 20px 0; }
        .instruction-header { font-weight: bold; color: #856404; margin-bottom: 10px; text-transform: uppercase; font-size: 13px; }
        
        .zone-badge { display: inline-block; background: #e9ecef; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; color: #495057; }

        .footer { padding: 20px; text-align: center; font-size: 11px; color: #888888; background-color: #f8f9fa; border-top: 1px solid #eeeeee; }
        .no-panic { font-weight: bold; color: #2d8a42; text-align: center; margin-top: 20px; font-size: 14px; border: 1px dashed #2d8a42; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header {{ $details['nature'] }}">
            <h1>FCPB - Vigilance & Sécurité</h1>
        </div>

        <div class="content">
            <p>Bonjour,</p>
            <p>Une nouvelle consigne de sécurité vient d'être diffusée concernant le personnel et les usagers du bâtiment.</p>

            <div class="subject-box">
                <span class="zone-badge">📍 Périmètre : {{ $details['zone'] }}</span>
                <h2>{{ $details['sujet'] }}</h2>
            </div>

            <p><strong>Instructions et détails :</strong></p>
            <div class="instruction-card">
                <div class="instruction-header">📋 Consignes à respecter :</div>
                <div style="white-space: pre-line; color: #333;">{{ $details['message'] }}</div>
            </div>

            @php
                $heureActuelle = now()->format('H:i');
            @endphp
            @if($heureActuelle >= "12:30" && $heureActuelle <= "13:30")
                <p style="color: #d9534f; font-size: 13px; font-style: italic;">
                    Note : Cette intervention coïncide avec la pause déjeuner (12h30-13h30).
                </p>
            @endif

            <div class="no-panic">
                ✅ SITUATION SOUS CONTRÔLE<br>
                <span style="font-weight: normal; font-size: 12px;">Restez attentifs aux prochaines annonces. Évacuation non requise.</span>
            </div>

            <p style="margin-top: 30px; font-size: 14px;">
                Merci de votre collaboration.<br>
                <strong>Le Service de Sécurité FCPB</strong>
            </p>
        </div>

        <div class="footer">
            Ceci est une notification automatique. Merci de ne pas y répondre.<br>
            Date d'émission : {{ now()->format('d/m/Y à H:i') }}<br>
            <strong>FCPB - Système Sécurisé 2026</strong>
        </div>
    </div>
</body>
</html>