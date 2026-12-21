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
$budget = new Budget(Ui\WebPage::getRequestValue('id', 'int') ?: null);
$editable = $budget->canEdit(\Ease\Shared::user());

if (Ui\WebPage::isPosted() && !$editable) {
    http_response_code(403);
    $budget->addStatusMessage(_('You are not allowed to change this record'), 'warning');
} elseif (Ui\WebPage::isPosted()) {
    if (isset($_POST['delete'])) {
        if ($budget->delete()) {
            $oPage->redirect('budgets.php');

            exit;
        }
    } else {
        $budget->takeForm($_POST);

        if ($budget->save()) {
            $oPage->redirect('budget.php?id='.$budget->getId());

            exit;
        }
    }
}

$title = $budget->getId() ? htmlspecialchars($budget->getRecordName()) : _('New Budget');
$oPage->addToHeader(new Ui\PageTop($title));
$oPage->container->addItem(new \Ease\Html\H2Tag($title));

if ($editable) {
    $oPage->container->addItem(new Ui\RecordForm($budget));

    if ($budget->getId()) {
        $oPage->container->addItem(new Ui\DeleteButton($budget->getId()));
    }
}

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
