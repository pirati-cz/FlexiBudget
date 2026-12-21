<?php

/**
 * FlexiBudget - Phinx database adapter of the Debian package.
 */

require_once '/usr/share/php/flexibudget/autoload.php';

\Ease\Shared::init(['DB_CONNECTION', 'DB_DATABASE'], '/etc/flexibudget/.env');

$engine = new \Ease\SQL\Engine();

return [
    'paths' => [
        'migrations' => ['/usr/lib/flexibudget/migrations'],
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
