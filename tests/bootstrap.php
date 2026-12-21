<?php

declare(strict_types=1);

/**
 * This file is part of the FlexiBudget package
 *
 * https://github.com/pirati-cz/FlexiBudget
 *
 * (c) Vítězslav Dvořák <http://vitexsoftware.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

require_once __DIR__.'/../vendor/autoload.php';

// Tests always use their own throw-away SQLite database.
$database = sys_get_temp_dir().'/flexibudget-test-'.getmypid().'.sqlite';
touch($database);
register_shutdown_function(static fn () => @unlink($database));

foreach (['DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => $database, 'APP_NAME' => 'FlexiBudget'] as $key => $value) {
    putenv($key.'='.$value);
    $_ENV[$key] = $value;
}

passthru('DB_CONNECTION=sqlite DB_DATABASE='.escapeshellarg($database).' '.escapeshellarg(__DIR__.'/../vendor/bin/phinx').' migrate -q -c '.escapeshellarg(__DIR__.'/../phinx-adapter.php'), $status);

if ($status !== 0) {
    exit($status);
}
