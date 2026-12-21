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
        $user->takeForm($_POST);

        if (User::isValidLogin((string) $user->getDataValue('login'))) {
            try {
                $user->saveToSQL(array_intersect_key($user->getData(), $user->columns + ['id' => true]));
                $me->addStatusMessage(_('Account saved'), 'success');

                if ($user->getId() === (int) $me->getUserID()) {
                    $user->userID = $user->getId();
                    $user->setUserLogin((string) $user->getDataValue('login'));
                    $user->logged = true;
                    \Ease\Shared::user($user);
                    $me = $user;
                }
            } catch (\Exception $exc) {
                $me->addStatusMessage(htmlspecialchars($exc->getMessage()), 'error');
            }
        } else {
            $me->addStatusMessage(_('A valid login and e-mail are required'), 'warning');
        }
    }
}

$oPage->addToHeader(new Ui\PageTop(htmlspecialchars($user->getUserName())));
$oPage->container->addItem(new \Ease\Html\H2Tag([
    new \Ease\Html\ImgTag(htmlspecialchars($user->getIcon()), '', ['height' => '48']),
    ' '.htmlspecialchars($user->getUserName()),
]));

if ($editable) {
    $oPage->container->addItem(new Ui\RecordForm($user));

    if ($user->getId() !== (int) $me->getUserID()) {
        $oPage->container->addItem(new Ui\DeleteButton($user->getId()));
    }
} else {
    $oPage->container->addItem(new \Ease\Html\PTag(htmlspecialchars((string) $user->getDataValue('email'))));
}

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
