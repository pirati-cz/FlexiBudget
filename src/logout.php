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

$_SESSION = [];
session_regenerate_id(true);

$oPage->addItem(new \Ease\TWB5\Container([
    new \Ease\Html\H2Tag(_('Good bye')),
    new \Ease\TWB5\LinkButton('login.php', _('Sign In'), 'success'),
], ['class' => 'text-center mt-5']));

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
