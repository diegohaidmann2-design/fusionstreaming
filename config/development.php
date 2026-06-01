<?php

/**
 * Configurações específicas para ambiente de desenvolvimento
 */

return [
    
    /*
    |--------------------------------------------------------------------------
    | Configurações de Desenvolvimento
    |--------------------------------------------------------------------------
    */
    
    'debug_bar' => true,
    'query_log' => true,
    'error_reporting' => E_ALL,
    'display_errors' => true,
    
    /*
    |--------------------------------------------------------------------------
    | CORS para desenvolvimento
    |--------------------------------------------------------------------------
    */
    
    'cors' => [
        'allowed_origins' => [
            'http://localhost',
            'http://localhost:80',
            'http://localhost/FusionSite',
        ],
        'allowed_methods' => ['*'],
        'allowed_headers' => ['*'],
        'supports_credentials' => true,
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Cache de desenvolvimento
    |--------------------------------------------------------------------------
    */
    
    'cache' => [
        'disable_cache' => false, // Para desenvolvimento mais rápido
        'cache_views' => false,
        'cache_config' => false,
        'cache_routes' => false,
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Logs de desenvolvimento
    |--------------------------------------------------------------------------
    */
    
    'logging' => [
        'level' => 'debug',
        'channels' => ['single', 'daily'],
        'query_log' => true,
        'api_requests' => true,
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Hot reload para desenvolvimento
    |--------------------------------------------------------------------------
    */
    
    'hot_reload' => [
        'enabled' => true,
        'watch_paths' => [
            'resources/js',
            'resources/css',
            'resources/views',
        ],
    ],
    
];