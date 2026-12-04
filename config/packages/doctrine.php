<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return App::config([
    'doctrine' => [
        'dbal' => [
            'url' => '%env(resolve:DATABASE_URL)%',
            'profiling_collect_backtrace' => '%kernel.debug%',
        ],
        'orm' => [
            'validate_xml_mapping' => true,
            'naming_strategy' => 'doctrine.orm.naming_strategy.underscore_number_aware',
            // Required by Doctrine ORM 3.8+ (the legacy schema API will be removed in ORM 4.0)
            'use_schema_editor_api' => true,
            // Since Symfony 8.2, the entities found by the container scan of src/ (see
            // config/services.php) are registered automatically: no "mappings" are needed.
            // Set explicitly so that a missing requirement throws instead of mapping nothing.
            'auto_discover_entities' => true,
        ],
    ],
    'when@test' => [
        'doctrine' => [
            'dbal' => [
                // The test database MUST be isolated from the dev one: the Foundry
                // "ResetDatabase" trait drops the schema, so a shared database means
                // running the test suite wipes the data you are working with.
                //
                // This suffix has NO effect on SQLite (the default driver here), which is
                // why the test DSN is overridden in .env.test. It takes over as soon as you
                // switch to MySQL/PostgreSQL, and "TEST_TOKEN" (set by ParaTest) then gives
                // each parallel process its own database.
                'dbname_suffix' => '_test%env(default::TEST_TOKEN)%',
            ],
        ],
    ],
]);
