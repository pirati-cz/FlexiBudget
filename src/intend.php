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
$intend = new Intend(Ui\WebPage::getRequestValue('id', 'int') ?: null);
$editable = $intend->canEdit(\Ease\Shared::user());

if (Ui\WebPage::isPosted() && !$editable) {
    http_response_code(403);
    $intend->addStatusMessage(_('You are not allowed to change this record'), 'warning');
} elseif (Ui\WebPage::isPosted()) {
    if (isset($_POST['delete'])) {
        if ($intend->delete()) {
            $oPage->redirect('intends.php');

            exit;
        }
    } else {
        $intend->takeForm($_POST);

        if ($intend->save()) {
            $oPage->redirect('intend.php?id='.$intend->getId());

            exit;
        }
    }
}

$title = $intend->getId() ? htmlspecialchars($intend->getRecordName()) : _('New Intend');
$oPage->addToHeader(new Ui\PageTop($title));

if ($intend->getId()) {
    $tabs = new \Ease\TWB5\Tabs();
    $tabs->addTab(_('Intend'), new Ui\SubjectShow($intend), true);
    $tabs->addTab(_('Votes'), new Ui\VotingShow($intend));

    if ($editable) {
        $tabs->addTab(_('Edit'), [new Ui\RecordForm($intend), new Ui\DeleteButton($intend->getId())]);
    }

    $oPage->container->addItem($tabs);
} else {
    $oPage->container->addItem(new \Ease\Html\H2Tag($title));
    $oPage->container->addItem(new Ui\RecordForm($intend));
}

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
