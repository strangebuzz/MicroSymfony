<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

// A variable (not a const) so this file can be loaded several times in the same process
$zenstruckFoundry = [
    // See full configuration: https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#full-default-bundle-configuration
    'zenstruck_foundry' => [
        'enable_auto_refresh_with_lazy_objects' => true,
        'persistence' => [
            // Flush only once per call of `PersistentObjectFactory::create()`
            'flush_once' => true,
        ],
        // How the ResetDatabase trait resets the test database: recreate the schema from the
        // mapping. Set explicitly because the default changes from "schema" to "auto" in Foundry 3.
        'orm' => [
            'reset' => [
                'mode' => 'schema',
            ],
        ],

        // If you use the `make:factory --test` command, you may need to uncomment the following.
        //  See https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#generate
        // services:
        //     App\Tests\Factory\:
        //         resource: '%kernel.project_dir%/tests/Factory/'
        //         autowire: true
        //         autoconfigure: true
    ],
];

return App::config([
    'when@dev' => $zenstruckFoundry,
    'when@test' => $zenstruckFoundry,
]);
