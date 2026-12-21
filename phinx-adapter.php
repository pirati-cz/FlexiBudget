<?php

/**
 * FlexiBudget - Phinx database adapter.
 */

include_once __DIR__.'/vendor/autoload.php';

// An explicitly exported DB_DATABASE (tests, CI) wins over the .env file.
\Ease\Shared::init(['DB_CONNECTION', 'DB_DATABASE'], getenv('DB_DATABASE') ? null : __DIR__.'/.env');

$sqlite = \Ease\Shared::cfg('DB_CONNECTION') === 'sqlite';

if ($sqlite && !file_exists(\Ease\Shared::cfg('DB_DATABASE'))) {
    touch(\Ease\Shared::cfg('DB_DATABASE'));
}

$engine = new \Ease\SQL\Engine();

return [
    'paths' => [
        'migrations' => [__DIR__.'/db/migrations'],
        'seeds' => [__DIR__.'/db/seeds'],
    ],
    'feature_flags' => ['unsigned_primary_keys' => false],
    'environments' => [
        'default_environment' => 'production',
        'production' => [
            'adapter' => \Ease\Shared::cfg('DB_CONNECTION'),
            'name' => $engine->database,
            'connection' => $engine->getPdo(),
        ],
    ],
];
