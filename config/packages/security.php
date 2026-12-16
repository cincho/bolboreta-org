<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

return App::config([
    'security' => [
        'password_hashers' => [
            PasswordAuthenticatedUserInterface::class => 'auto',
        ],

        'providers' => [
            'users_in_memory' => [
                'memory' => null,
            ],
        ],
        'firewalls' => [
            'dev' => [
                'pattern' => '^/(_profiler(/|$)|(_wdt|assets|build)/)',
                'security' => false,
            ],
            'clients' => [
                'lazy' => true,
                'provider' => 'users_in_memory',
                'user_checker_on_refresh' => true,
                'form_login' => [
                    'login_path' => 'crm_login',
                    'check_path' => 'crm_login',
                ],
            ],
        ],
    ],
]);
