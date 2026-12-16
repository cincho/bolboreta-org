<?php

namespace Symfony\Component\Routing\Loader\Configurator;

use App\Page\Controller\RootController;

return Routes::config([
    'root' => [
        'controller' => [RootController::class, 'root'],
        'path' => '/',
    ],
    'page' => [
        'resource' => '../../src/Page/Controller',
        'type' => 'attribute',
        'trailing_slash_on_root' => false,
        'prefix' => [
            'en' => '/en',
            'es' => '/es',
            'gl' => '/gl',
        ],
    ],
    'client' => [
        'resource' => '../../src/Crm/Controller',
        'type' => 'attribute',
        'trailing_slash_on_root' => false,
        'prefix' => [
            'en' => '/en/client',
            'es' => '/es/cliente',
            'gl' => '/gl/cliente',
        ],
    ],
]);
