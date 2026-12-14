<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return App::config([
    'framework' => [
        'default_locale' => 'en',
        'enabled_locales' => ['en', 'es', 'gl'],
        'translator' => [
            'default_path' => '%kernel.project_dir%/translations',
        ],
    ],
]);
