<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use App\Account\Entity\Account;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

return App::config([
    'security' => [
        'password_hashers' => [
            PasswordAuthenticatedUserInterface::class => 'auto',
        ],

        'providers' => [
            'account_provider' => [
                'entity' => [
                    'class' => Account::class,
                    'property' => 'username',
                ],
            ],
        ],
        'firewalls' => [
            'dev' => [
                'pattern' => '^/(_profiler(/|$)|(_wdt|assets|build)/)',
                'security' => false,
            ],
            'clients' => [
                'lazy' => true,
                'provider' => 'account_provider',
                'user_checker_on_refresh' => true,
                'form_login' => [
                    'login_path' => 'crm_login',
                    'check_path' => 'crm_login',
                ],
                'logout' => [
                    'path' => 'crm_logout',
                ],
            ],
        ],
    ],
]);
