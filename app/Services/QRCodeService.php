<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QRCodeService
{
    /**
     * Génère un QR Code pour un rendez-vous et retourne le chemin ou le format SVG
     * * @param string $token Le token unique du rendez-vous
     * @param int $size Taille en pixels
     * @return string
     */
    public function generateForRdv($token, $size = 200)
    {
        // On génère un QR code qui contient l'URL de check-in rapide
        $url = route('visites.scan', ['code' => $token]);

        return QrCode::size($size)
            ->format('svg')
            ->margin(1)
            ->errorCorrection('H') // Haute tolérance aux erreurs (utile si le badge est un peu plié)
            ->color(13, 110, 253)  // Couleur bleue primaire de votre charte
            ->generate($url);
    }

    /**
     * Sauvegarde le QR Code en tant qu'image sur le disque (pour impression ultérieure)
     */
    public function saveQrCodeToDisk($token)
    {
        $filename = 'qrcodes/qr_' . $token . '.png';
        $path = storage_path('app/public/' . $filename);

        QrCode::format('png')
            ->size(300)
            ->merge(public_path('img/logo-icon.png'), .3, true) // Optionnel: Ajoute votre logo au centre
            ->generate($token, $path);

        return $filename;
    }
}