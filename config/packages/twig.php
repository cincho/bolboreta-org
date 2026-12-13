<?php

declare(strict_types=1);

return [
    'twig' => [
        'file_name_pattern' => '*.twig',
        'globals' => [
            'company_email' => '%app.company_email%'
        ]
    ],
    'when@test' => [
        'twig' => [
            'strict_variables' => true,
        ],
    ],
];
