<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code de confirmation FCPB</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td style="padding: 20px 0;">
                <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 8px; overflow: hidden; shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    
                    <tr>
                        <td style="background: linear-gradient(90deg, #28a745 70%, #ffc107 30%); height: 6px;"></td>
                    </tr>

                    <tr>
                        <td style="padding: 30px 20px; text-align: center; background-color: #ffffff;">
                            <h1 style="margin: 0; color: #28a745; font-size: 24px; text-transform: uppercase; letter-spacing: 1px;">
                                FCPB <span style="color: #333; font-weight: normal;">| Sécurité</span>
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 20px 40px; color: #444444; line-height: 1.6;">
                            <p style="font-size: 16px; margin-bottom: 20px;">Bonjour,</p>
                            <p style="font-size: 16px; margin-bottom: 25px;">
                                Une tentative de connexion à votre compte a été détectée sur le <strong>Système de Gestion des Visiteurs</strong>. 
                                Veuillez utiliser le code de vérification suivant pour valider votre accès :
                            </p>

                            <div style="text-align: center; margin: 30px 0;">
                                <div style="display: inline-block; background-color: #f8f9fa; border: 2px dashed #28a745; border-radius: 10px; padding: 20px 40px;">
                                    <span style="font-size: 42px; font-weight: bold; color: #28a745; letter-spacing: 10px; font-family: monospace;">
                                        {{ $code }}
                                    </span>
                                </div>
                                <p style="font-size: 13px; color: #888888; margin-top: 15px;">
                                    Ce code est valide pendant <strong>{{ $expiresAt ?? 15 }} minutes</strong>.
                                </p>
                            </div>

                            <p style="font-size: 14px; color: #666666; border-left: 4px solid #ffc107; padding-left: 15px; margin-top: 30px;">
                                <strong>Note de sécurité :</strong> Si vous n'avez pas tenté de vous connecter, veuillez ignorer cet email ou contacter l'administration système.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #f8f9fa; padding: 20px; text-align: center; color: #999999; font-size: 12px;">
                            <p style="margin: 0;">&copy; {{ date('Y') }} Faîtière des Caisses Populaires du Burkina (FCPB)</p>
                            <p style="margin: 5px 0 0 0;">Ceci est un message automatique, merci de ne pas y répondre.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>