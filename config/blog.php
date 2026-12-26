<?php

return [
    'tagline' => 'Roteiros de viagem pelo Brasil',
    'description' => 'Roteiros pelo Brasil com mapa, época certa e o que combinar antes de sair de casa.',

    // Liga a visita ao painel sem senha (somente leitura) e os avisos de projeto de exemplo.
    'demo' => (bool) env('BLOG_DEMO', false),
    'demo_email' => 'visita@example.com',

    // Conta criada por "php artisan blog:admin". Defina só no ambiente, nunca no código.
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrador'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
