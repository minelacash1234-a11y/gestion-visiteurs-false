<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue chez FCPB</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Helvetica, Arial, sans-serif; background-color: #f4f7f9; color: #333;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed;">
        <tr>
            <td align="center" style="padding: 40px 0;">
                {{-- Conteneur Principal --}}
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; shadow: 0 4px 6px rgba(0,0,0,0.1); border: 1px solid #e1e8ed;">
                    
                    {{-- Header avec dégradé bleu --}}
                    <tr>
                        <td align="center" style="padding: 40px 20px; background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: #ffffff;">
                            <h1 style="margin: 0; font-size: 24px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                                FCPB GESTION VISITEURS
                            </h1>
                            <p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 16px;">Activation de votre compte agent</p>
                        </td>
                    </tr>

                    {{-- Corps du message --}}
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="margin: 0 0 20px 0; color: #212529; font-size: 20px;">Bonjour {{ $agent->nom_complet }},</h2>
                            <p style="margin: 0 0 20px 0; line-height: 1.6; color: #495057;">
                                Votre accès à la plateforme de gestion des visiteurs de la **FCPB** a été configuré par l'administration. 
                                Vous recevrez désormais des notifications en temps réel lors de l'arrivée de vos visiteurs à l'accueil.
                            </p>

                            {{-- Encadré des identifiants --}}
                            <div style="background-color: #f8f9fa; border-left: 4px solid #0d6efd; padding: 20px; margin-bottom: 30px;">
                                <p style="margin: 0 0 10px 0; font-weight: bold; color: #0d6efd; text-transform: uppercase; font-size: 13px;">Vos accès sécurisés :</p>
                                <table width="100%">
                                    <tr>
                                        <td width="100" style="color: #6c757d; font-size: 14px; padding: 5px 0;">Email :</td>
                                        <td style="font-weight: 600; font-size: 14px;">{{ $agent->email }}</td>
                                    </tr>
                                    <tr>
                                        <td width="100" style="color: #6c757d; font-size: 14px; padding: 5px 0;">Mot de passe :</td>
                                        <td style="font-family: monospace; font-weight: 600; font-size: 16px; color: #dc3545;">{{ $password }}</td>
                                    </tr>
                                </table>
                            </div>

                            {{-- Bouton d'action --}}
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <a href="{{ config('app.url') }}" target="_blank" style="display: inline-block; padding: 15px 30px; background-color: #0d6efd; color: #ffffff; text-decoration: none; border-radius: 50px; font-weight: bold; font-size: 16px; box-shadow: 0 4px 11px rgba(13, 110, 253, 0.35);">
                                            Se connecter à l'interface
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 30px 0 0 0; font-size: 14px; color: #6c757d; font-style: italic; text-align: center;">
                                Pour votre sécurité, nous vous conseillons de modifier ce mot de passe dès votre première connexion.
                            </p>
                        </td>
                    </tr>

                    {{-- Pied de page --}}
                    <tr>
                        <td style="padding: 20px 30px; background-color: #f1f4f9; border-top: 1px solid #e1e8ed; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #adb5bd;">
                                &copy; {{ date('Y') }} Faîtière des Caisses Populaires du Burkina (FCPB).<br>
                                Ce mail est automatique, merci de ne pas y répondre.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>