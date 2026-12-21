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
$oPage->addToHeader(new Ui\PageTop(_('FlexiBudget')));
$oPage->container->addItem(new Ui\Tree('tree'));

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
