<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return App::config([
    'doctrine_migrations' => [
        'enable_service_migrations' => true,
        'migrations_paths' => [
            'App\Migrations' => '%kernel.project_dir%/src/Migrations',
        ],
        'enable_profiler' => true,
    ],
]);
