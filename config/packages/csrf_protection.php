<?php

declare(strict_types=1);

return [
    'framework' => [
        'csrf_protection' => [
            'stateless_token_ids' => [
                'submit',
                'authenticate',
                'logout',
                'switch_user',
            ],
        ],
    ],
];
