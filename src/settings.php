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

require_once __DIR__.'/init.php';

$oPage->onlyForLogged();
$oPage->addToHeader(new Ui\PageTop(_('Settings')));
$oPage->container->addItem(new \Ease\TWB5\LinkButton('changepassword.php', _('Password Change'), 'warning'));

if (\Ease\Shared::user()->isAdmin()) {
    $oPage->container->addItem(new \Ease\TWB5\LinkButton('flexibee.php', _('AbraFlexi servers'), 'secondary'));
}

$oPage->container->addItem(new Ui\FlexiBeeStatus());

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
