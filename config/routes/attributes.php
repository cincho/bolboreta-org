<?php

namespace Symfony\Component\Routing\Loader\Configurator;

return Routes::config([
    'controllers' => [
        'resource' => '../../src/Page/Controller',
        'type' => 'attribute',
        'trailing_slash_on_root' => false,
        'prefix' => [
            'en' => '/en',
            'es' => '/es',
            'gl' => '/gl',
        ],
    ],
]);
