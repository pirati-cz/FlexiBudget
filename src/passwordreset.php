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

// Keep the token out of requests to other hosts.
header('Referrer-Policy: no-referrer');

$token = (string) Ui\WebPage::getRequestValue('token');
$user = User::findByResetToken($token);

if ($user === null) {
    \Ease\Shared::user()->addStatusMessage(_('The reset link is invalid or has expired'), 'warning');
    $oPage->redirect('passwordrecovery.php');

    exit;
}

if (Ui\WebPage::isPosted()) {
    $password = (string) ($_POST['password'] ?? '');

    if (\strlen($password) < 8) {
        $user->addStatusMessage(_('Password must have at least 8 characters'), 'warning');
    } elseif ($password !== (string) ($_POST['confirmation'] ?? '')) {
        $user->addStatusMessage(_('Passwords do not match'), 'warning');
    } elseif ($user->passwordChange($password)) {
        $user->addStatusMessage(_('Password changed'), 'success');
        $oPage->redirect('login.php');

        exit;
    }
}

$oPage->addToHeader(new Ui\PageTop(_('Password recovery')));
$form = new \Ease\TWB5\Form(['method' => 'post']);
$form->addItem(new \Ease\Html\InputHiddenTag('token', htmlspecialchars($token)));

foreach (['password' => _('New password'), 'confirmation' => _('Password confirmation')] as $name => $title) {
    $form->addItem(new \Ease\TWB5\FormGroup($title, new \Ease\Html\InputTag($name, '', ['type' => 'password', 'required' => 'required', 'autocomplete' => 'new-password'])));
}

$form->addItem(new \Ease\TWB5\SubmitButton(_('Save'), 'success'));
$oPage->container->addItem($form);

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
