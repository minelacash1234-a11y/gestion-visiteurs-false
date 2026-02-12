<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * Les proxys de confiance pour cette application.
     * * En mettant '*', nous faisons confiance à Ngrok pour nous transmettre 
     * correctement l'adresse IP et le protocole (HTTPS) du visiteur.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies = '*';

    /**
     * Les en-têtes qui doivent être utilisés pour détecter les proxys.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}