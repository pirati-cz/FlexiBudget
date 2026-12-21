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

if (Ui\WebPage::isPosted()) {
    $password = (string) ($_POST['password'] ?? '');

    if (!$me->validatePassword((string) ($_POST['current'] ?? ''))) {
        $me->addStatusMessage(_('Current password is wrong'), 'warning');
    } elseif (\strlen($password) < 8) {
        $me->addStatusMessage(_('Password must have at least 8 characters'), 'warning');
    } elseif ($password !== (string) ($_POST['confirmation'] ?? '')) {
        $me->addStatusMessage(_('Passwords do not match'), 'warning');
    } elseif ($me->passwordChange($password)) {
        $me->setDataValue('password', User::encryptPassword($password));
        $me->addStatusMessage(_('Password changed'), 'success');
    }
}

$oPage->addToHeader(new Ui\PageTop(_('Password Change')));
$form = new \Ease\TWB5\Form(['method' => 'post']);

foreach (['current' => _('Current password'), 'password' => _('New password'), 'confirmation' => _('Password confirmation')] as $name => $title) {
    $form->addItem(new \Ease\TWB5\FormGroup($title, new \Ease\Html\InputTag($name, '', ['type' => 'password', 'required' => 'required'])));
}

$form->addItem(new \Ease\TWB5\SubmitButton(_('Save'), 'success'));
$oPage->container->addItem($form);

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
