<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

/**
 * @see https://symfony.com/blog/new-in-symfony-7-4-better-php-configuration
 */
return App::config([
    'framework' => [
        'asset_mapper' => [
            // The paths to make available to the asset mapper.
            'paths' => [
                'assets/' => '',
            ],
            'missing_import_mode' => 'strict',

            // Since Symfony 8.2: supply chain protections for the JavaScript packages.
            // Add Subresource Integrity (SRI) hashes to the import map and to the preload links.
            'importmap_integrity_algorithms' => ['sha384'],
            // "importmap:update" ignores versions published less than 7 days ago.
            'minimum_release_age' => 604800,
        ],
    ],
    'when@prod' => [
        'framework' => [
            'asset_mapper' => [
                'missing_import_mode' => 'warn',
            ],
        ],
    ],
]);
