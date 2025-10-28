<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Auto-Discovery
    |--------------------------------------------------------------------------
    |
    | Enable automatic discovery of service interfaces and implementations.
    | When enabled, the package will scan app/Services and app/Interfaces
    | directories and automatically bind matching pairs.
    |
    */
    'auto_discover' => env('SERVICE_CONTRACTS_AUTO_DISCOVER', true),

    /*
    |--------------------------------------------------------------------------
    | Service Bindings
    |--------------------------------------------------------------------------
    |
    | Manually define service interface to implementation bindings.
    | These bindings take precedence over auto-discovered services.
    |
    | Example:
    | 'services' => [
    |     \App\Interfaces\UserServiceInterface::class => \App\Services\UserService::class,
    |     \App\Interfaces\PostServiceInterface::class => \App\Services\PostService::class,
    | ],
    |
    */
    'services' => [
        // Add your manual service bindings here
    ],

    /*
    |--------------------------------------------------------------------------
    | Service Paths
    |--------------------------------------------------------------------------
    |
    | Customize the paths where the package looks for services and interfaces
    | during auto-discovery.
    |
    */
    'paths' => [
        'services' => app_path('Services'),
        'interfaces' => app_path('Interfaces'),
    ],
];