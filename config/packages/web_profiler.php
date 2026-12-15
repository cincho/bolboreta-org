<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

return App::config([
    'when@dev' => [
        'web_profiler' => [
            'toolbar' => true,
        ],
        'framework' => [
            'profiler' => [
                'excluded_paths' => [
                    '^/\.well-known/',
                    '^/favicon\.ico$',
                ],
            ],
        ],
    ],

    'when@test' => [
        'framework' => [
            'profiler' => [
                'collect' => false,
            ],
        ],
    ],
]);
