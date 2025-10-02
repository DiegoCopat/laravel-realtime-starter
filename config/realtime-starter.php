<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Brand Configuration
    |--------------------------------------------------------------------------
    |
    | Configurazione del brand aziendale (Connetrio)
    |
    */

    'brand' => [
        'name' => env('APP_NAME', 'Connetrio'),
        'logo' => '/images/logo.svg',
        'favicon' => '/images/favicon.png',
    ],

    /*
    |--------------------------------------------------------------------------
    | Theme Colors
    |--------------------------------------------------------------------------
    |
    | Schema colori del tema. Questi colori vengono usati in Tailwind.
    |
    */

    'theme' => [
        'primary' => [
            '50' => '#eff6ff',
            '100' => '#dbeafe',
            '200' => '#bfdbfe',
            '300' => '#93c5fd',
            '400' => '#60a5fa',
            '500' => '#3b82f6',
            '600' => '#2563eb',
            '700' => '#1d4ed8',
            '800' => '#1e40af',
            '900' => '#1e3a8a',
            '950' => '#172554',
        ],
        'secondary' => [
            '50' => '#f0fdfa',
            '100' => '#ccfbf1',
            '200' => '#99f6e4',
            '300' => '#5eead4',
            '400' => '#2dd4bf',
            '500' => '#14b8a6',
            '600' => '#0d9488',
            '700' => '#0f766e',
            '800' => '#115e59',
            '900' => '#134e4a',
            '950' => '#042f2e',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Architecture Pattern
    |--------------------------------------------------------------------------
    |
    | Configurazione del pattern architetturale
    |
    */

    'architecture' => [
        // Usa il pattern Controller -> Request -> Service -> Repository
        'use_service_layer' => true,
        'use_repository_layer' => true,

        // Namespace base
        'namespaces' => [
            'services' => 'App\\Services',
            'repositories' => 'App\\Repositories',
        ],

        // Directories
        'paths' => [
            'services' => app_path('Services'),
            'repositories' => app_path('Repositories'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Real-Time Configuration
    |--------------------------------------------------------------------------
    |
    | Configurazione per Laravel Reverb e broadcasting
    |
    */

    'realtime' => [
        // Usa Reverb per real-time
        'enabled' => true,

        // Canali predefiniti
        'channels' => [
            'notifications' => 'notifications',
            'presence' => 'online',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | UI Components
    |--------------------------------------------------------------------------
    |
    | Componenti UI predefiniti da includere
    |
    */

    'components' => [
        'sidebar' => true,
        'navbar' => true,
        'footer' => true,
        'notifications' => true,
        'toast' => true,
        'modal' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Features
    |--------------------------------------------------------------------------
    |
    | Features da abilitare durante l'installazione
    |
    */

    'features' => [
        'authentication' => true,
        'two_factor' => false,
        'api_tokens' => true,
        'teams' => false,
        'profile_photos' => true,
    ],

];