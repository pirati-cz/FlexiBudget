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

namespace FlexiBudget;

\defined('APP_NAME') || \define('APP_NAME', 'FlexiBudget');

$autoloadPaths = [
    __DIR__.'/../vendor/autoload.php',         // Development
    '/usr/share/php/flexibudget/autoload.php', // Debian deployment
];

foreach ($autoloadPaths as $autoloadPath) {
    if (file_exists($autoloadPath)) {
        require_once $autoloadPath;

        break;
    }
}

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// Ease stores messages in the session on redirect but does not show them again.
$flashMessages = $_SESSION[APP_NAME]['EaseMessages'] ?? [];
unset($_SESSION[APP_NAME]['EaseMessages']);

\Ease\Shared::init(
    ['DB_CONNECTION', 'DB_DATABASE'],
    \dirname(__DIR__).'/.env',
);
\Ease\Locale::singleton(\PHP_SAPI === 'cli' ? null : Ui\WebPage::preferredLocale(), '../i18n', 'flexibudget');
// Ease\Locale sets LANGUAGUE (typo); gettext on some systems needs LANGUAGE.
putenv('LANGUAGE='.(\Ease\Locale::$localeUsed ?? 'en_US'));

\defined('EASE_LOGGER') || \define('EASE_LOGGER', 'syslog');

\Ease\Shared::user(null, '\FlexiBudget\User');

// Disabled, removed or re-passworded accounts lose their sessions at once.
$currentUser = \Ease\Shared::user();

if ($currentUser instanceof User && $currentUser->isLogged() && !$currentUser->refresh()) {
    \Ease\Shared::user(new User());
}

/**
 * @global Ui\WebPage $oPage
 */
$oPage = new Ui\WebPage();
Ui\PageTop::$flash = $flashMessages;
