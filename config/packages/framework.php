<?php

declare(strict_types=1);

return [
    'framework' => [
        'secret' => '%env(APP_SECRET)%',
        'session' => [
            'isolate_attributes' => true,
        ],
    ],
    'when@test' => [
        'framework' => [
            'test' => true,
        ],
    ],
];
