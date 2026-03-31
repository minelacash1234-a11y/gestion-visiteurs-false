<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // 1. CONFIGURATION NGROK / PROXIES (HTTPS)
        $middleware->trustProxies(at: '*');

        // 2. ALIAS DES MIDDLEWARES
        $middleware->alias([
            // Middleware pour les accès administrateurs
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            
            // Middleware pour la vérification du statut (ACTIF/INACTIF)
            'check.status' => \App\Http\Middleware\CheckAccountStatus::class,
            
            // Middleware pour les horaires d'ouverture (12h30-13h30, etc.)
            'check.opening.hours' => \App\Http\Middleware\CheckOpeningHours::class,
        ]);

        // 3. REDIRECTION APRÈS AUTHENTIFICATION
        $middleware->redirectTo(
            guests: '/login',
            users: '/tableau-de-bord'
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();