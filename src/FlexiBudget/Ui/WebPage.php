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

namespace FlexiBudget\Ui;

/**
 * Application page.
 */
class WebPage extends \Ease\TWB5\WebPage
{
    public \Ease\TWB5\Container $container;

    public function __construct(string $pageTitle = 'FlexiBudget')
    {
        parent::__construct($pageTitle);
        \Ease\TWB5\Part::jQueryze();
        $this->includeCss('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css');
        $this->includeCss('css/default.css');
        $this->head->addItem('<link rel="shortcut icon" type="image/svg+xml" href="images/poklad.svg">');
        $this->container = $this->addToMain(new \Ease\TWB5\Container(null, ['class' => 'mt-3']));
    }

    /**
     * Is the value safe to redirect to, that is a path on this server?
     *
     * Browsers drop tabs and newlines and read a backslash as a slash, so any
     * of those could turn an innocent looking path into "//other.host".
     */
    public static function isLocalPath(string $url): bool
    {
        return preg_match('~^/(?!/)[^\x00-\x20\x7f\\\\]*$~D', $url) === 1;
    }

    public static function preferredLocale(): string
    {
        $available = ['cs' => 'cs_CZ', 'en' => 'en_US'];
        $accepted = substr((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), 0, 2);

        return $available[$accepted] ?? 'cs_CZ';
    }

    public function onlyForLogged($loginPage = 'login.php', $message = null)
    {
        if (parent::onlyForLogged($loginPage, $message)) {
            exit;
        }

        return false;
    }

    public function onlyForAdmin(string $loginPage = 'login.php'): void
    {
        $this->onlyForLogged($loginPage);

        if (!\Ease\Shared::user()->isAdmin()) {
            \Ease\Shared::user()->addStatusMessage(_('Sign in as admin first'), 'warning');
            $this->redirect($loginPage);

            exit;
        }
    }
}
