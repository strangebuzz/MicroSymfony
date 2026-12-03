<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\App;

// PHP version of the symfony/security-csrf recipe file (csrf_protection.yaml),
// it holds the whole CSRF configuration of the project.
return App::config([
    'framework' => [
        'form' => [
            'csrf_protection' => [
                'token_id' => 'submit',
            ],
        ],
        // Enable stateless CSRF protection
        'csrf_protection' => [
            'stateless_token_ids' => [
                'submit',       // forms (see token_id above)
                'authenticate', // from the recipe
                'logout',       // from the recipe
                'switch_user',  // from the recipe
            ],
        ],
    ],
]);
