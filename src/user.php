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
$me = \Ease\Shared::user();
$user = new User(Ui\WebPage::getRequestValue('id', 'int') ?: (int) $me->getUserID());

if (!$user->getId()) {
    $oPage->redirect('users.php');

    exit;
}

$editable = $me->canEdit($user);

if (Ui\WebPage::isPosted() && $editable) {
    if (isset($_POST['delete'])) {
        if ($user->getId() !== (int) $me->getUserID() && $user->deleteFromSQL(['id' => $user->getId()])) {
            $me->addStatusMessage(_('Account deleted'), 'success');
            $oPage->redirect('users.php');

            exit;
        }

        $me->addStatusMessage(_('You cannot delete your own account'), 'warning');
    } else {
        $oldEmail = (string) $user->getDataValue('email');
        $user->takeForm($_POST);
        $problem = $user->validateProfile();

        // Whoever controls the address controls the account.
        if ($problem === null && $user->getId() === (int) $me->getUserID() && $user->getDataValue('email') !== $oldEmail && !$me->validatePassword((string) ($_POST['current'] ?? ''))) {
            $problem = _('Current password is wrong');
        }

        if ($problem !== null) {
            $me->addStatusMessage($problem, 'warning');
        } else {
            try {
                $user->saveToSQL(array_intersect_key($user->getData(), $user->columns + ['id' => true]));

                if ($user->getDataValue('email') !== $oldEmail) {
                    $user->revokeResetToken();
                }

                $me->addStatusMessage(_('Account saved'), 'success');

                if ($user->getId() === (int) $me->getUserID()) {
                    $me->refresh();
                }
            } catch (\Exception $exc) {
                $me->addStatusMessage(htmlspecialchars($exc->getMessage()), 'error');
            }
        }
    }
}

$oPage->addToHeader(new Ui\PageTop(htmlspecialchars($user->getUserName())));
$oPage->container->addItem(new \Ease\Html\H2Tag([
    new \Ease\Html\ImgTag(htmlspecialchars($user->getIcon()), '', ['height' => '48']),
    ' '.htmlspecialchars($user->getUserName()),
]));

if ($editable) {
    $form = new Ui\RecordForm($user);

    if ($user->getId() === (int) $me->getUserID()) {
        $form->addItem(new \Ease\TWB5\FormGroup(_('Current password (only to change the e-mail)'), new \Ease\Html\InputTag('current', '', ['type' => 'password', 'autocomplete' => 'current-password'])));
    }

    $oPage->container->addItem($form);

    if ($user->getId() !== (int) $me->getUserID()) {
        $oPage->container->addItem(new Ui\DeleteButton($user->getId()));
    }
} else {
    $oPage->container->addItem(new \Ease\Html\PTag(htmlspecialchars((string) $user->getDataValue('email'))));
}

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
