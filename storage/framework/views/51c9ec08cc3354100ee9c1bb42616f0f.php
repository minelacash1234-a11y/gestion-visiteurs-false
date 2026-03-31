<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification d'Évaluation FCPB</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f4f7f6; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f4f7f6; padding-bottom: 40px; padding-top: 20px; }
        .main { background-color: #ffffff; margin: 0 auto; width: 100%; max-width: 600px; border-spacing: 0; color: #333333; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-collapse: separate; }
        
        /* Header Vert FCPB (#2d8a42) */
        .header { background-color: #2d8a42; padding: 30px; text-align: center; color: #ffffff; }
        .header img { height: 70px; width: auto; margin-bottom: 10px; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #ffffff; }

        .content { padding: 40px 30px; }
        .greeting { font-size: 18px; font-weight: bold; margin-bottom: 15px; color: #2d8a42; }
        
        .score-card { 
            background-color: <?php echo e($evaluation->satisfaction_globale <= 2 ? '#fff5f5' : '#f1f8f1'); ?>; 
            border: 2px solid <?php echo e($evaluation->satisfaction_globale <= 2 ? '#dc3545' : '#2d8a42'); ?>; 
            border-radius: 15px; 
            padding: 25px; 
            text-align: center; 
            margin: 25px 0; 
        }
        .score-value { 
            font-size: 54px; 
            font-weight: 800; 
            color: <?php echo e($evaluation->satisfaction_globale <= 2 ? '#dc3545' : '#2d8a42'); ?>; 
            margin: 0;
        }
        .score-label { font-size: 14px; text-transform: uppercase; font-weight: bold; color: #666; margin: 0; }

        .details-table { width: 100%; border-top: 1px solid #eeeeee; margin-top: 20px; padding-top: 20px; border-collapse: collapse; }
        .details-table td { padding: 8px 0; font-size: 15px; vertical-align: top; }
        .label { font-weight: bold; color: #555; width: 140px; }

        .comment-box { 
            background-color: #f9f9f9; 
            border-left: 4px solid #2d8a42; 
            padding: 15px; 
            margin-top: 10px; 
            font-style: italic; 
            color: #555; 
            border-radius: 0 8px 8px 0;
        }

        .btn-wrapper { text-align: center; padding: 30px 0 10px 0; }
        .btn { 
            background-color: #2d8a42; 
            color: #ffffff !important; 
            padding: 15px 35px; 
            text-decoration: none; 
            border-radius: 8px; 
            font-weight: bold; 
            display: inline-block;
        }

        .footer { text-align: center; padding: 25px; font-size: 12px; color: #999999; line-height: 1.5; background-color: #fafafa; }
    </style>
</head>
<body>
    <center class="wrapper">
        <table class="main" width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="header">
                    
                    <?php $logoPath = public_path('img/logo-fcpb.png'); ?>
                    <?php if(file_exists($logoPath)): ?>
                        <img src="<?php echo e($message->embed($logoPath)); ?>" alt="Logo FCPB">
                    <?php else: ?>
                        
                        <div style="font-size: 24px; font-weight: bold; color: #ffffff; margin-bottom: 10px;">FCPB</div>
                    <?php endif; ?>
                    <h1>Qualité de Service</h1>
                </td>
            </tr>

            <tr>
                <td class="content">
                    <p class="greeting">Bonjour <?php echo e($notifiable->nom ?? 'Collaborateur'); ?>,</p>
                    <p>Un retour d'expérience vient d'être enregistré concernant une visite à la <strong>FCPB</strong>.</p>

                    <div class="score-card">
                        <p class="score-label">Satisfaction Globale</p>
                        <p class="score-value"><?php echo e($evaluation->satisfaction_globale); ?><small style="font-size: 24px;">/5</small></p>
                        <?php if($evaluation->satisfaction_globale <= 2): ?>
                            <p style="color: #dc3545; font-weight: bold; margin: 10px 0 0 0; text-transform: uppercase; font-size: 13px;">⚠️ Alerte : Niveau de satisfaction faible</p>
                        <?php endif; ?>
                    </div>

                    <table class="details-table">
                        <tr>
                            <td class="label">Visiteur :</td>
                            <td><?php echo e($visite->visiteur->nom ?? 'Visiteur'); ?> <?php echo e($visite->visiteur->prenom ?? ''); ?></td>
                        </tr>
                        <tr>
                            <td class="label">Agent concerné :</td>
                            <td><?php echo e($visite->agent->nom_complet ?? ($visite->agent_visite ?? 'Non spécifié')); ?></td>
                        </tr>
                        <tr>
                            <td class="label">Date de visite :</td>
                            <td><?php echo e($visite->created_at ? $visite->created_at->format('d/m/Y à H:i') : date('d/m/Y')); ?></td>
                        </tr>
                    </table>

                    <p style="margin-top: 25px; font-weight: bold; color: #555; margin-bottom: 5px;">Commentaire du membre :</p>
                    <div class="comment-box">
                        "<?php echo e($evaluation->commentaire ?: 'Le visiteur n\'a pas laissé de commentaire écrit.'); ?>"
                    </div>

                    <div class="btn-wrapper">
                        <a href="<?php echo e(config('app.url')); ?>" class="btn">Accéder au tableau de bord</a>
                    </div>
                </td>
            </tr>

            <tr>
                <td class="footer">
                    <strong>Faîtière des Caisses Populaires du Burkina (FCPB)</strong><br>
                    Ouagadougou, Burkina Faso<br>
                    <span style="color: #2d8a42; font-weight: bold;">L'excellence au service de nos membres.</span><br><br>
                    © <?php echo e(date('Y')); ?> - Système de Gestion des Visiteurs
                </td>
            </tr>
        </table>
    </center>
</body>
</html><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/Gestion/notifications/evaluation.blade.php ENDPATH**/ ?>