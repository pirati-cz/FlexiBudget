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

$oPage->onlyForAdmin();
$flexiBees = new FlexiBees(Ui\WebPage::getRequestValue('id', 'int') ?: null);

if (Ui\WebPage::isPosted()) {
    if (isset($_POST['delete'])) {
        $flexiBees->delete();
        $oPage->redirect('flexibee.php');

        exit;
    }

    $flexiBees->takeForm($_POST);

    if ($flexiBees->save()) {
        $oPage->redirect('flexibee.php?id='.$flexiBees->getId());

        exit;
    }
}

$oPage->addToHeader(new Ui\PageTop(_('AbraFlexi server')));
$oPage->container->addItem(new Ui\RecordForm($flexiBees));

if ($flexiBees->getId()) {
    $oPage->container->addItem(new Ui\DeleteButton($flexiBees->getId()));
}

$list = new \Ease\Html\UlTag(null, ['class' => 'mt-4']);

foreach ($flexiBees->getListing() as $server) {
    $list->addItemSmart(new \Ease\Html\ATag('flexibee.php?id='.(int) $server['id'], htmlspecialchars($server['name'].' ('.$server['url'].')')));
}

$oPage->container->addItem($list);

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
