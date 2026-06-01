<?php

return [
    'except' => [
        // Excluir rotas desnecessárias do Ziggy
        'debugbar.*',
        'ignition.*',
        '_debugbar.*',
    ],
    
    'groups' => [
        // Agrupar rotas por contexto
        'admin' => ['admin.*'],
        'api' => ['api.*'],
        'auth' => ['login', 'logout', 'register', 'password.*', 'verification.*'],
        'public' => ['home', 'servicos', 'planos', 'contato', 'blog.*'],
    ],
];