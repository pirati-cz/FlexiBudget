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

$user = new User();

if (Ui\WebPage::isPosted()) {
    $user->takeForm($_POST);
    $login = (string) $user->getDataValue('login');
    $email = (string) $user->getDataValue('email');
    $password = (string) ($_POST['password'] ?? '');

    if (!User::isValidLogin($login) || !filter_var($email, \FILTER_VALIDATE_EMAIL)) {
        $user->addStatusMessage(_('A valid login and e-mail are required'), 'warning');
    } elseif (\strlen($password) < 8) {
        $user->addStatusMessage(_('Password must have at least 8 characters'), 'warning');
    } elseif ($password !== (string) ($_POST['confirmation'] ?? '')) {
        $user->addStatusMessage(_('Passwords do not match'), 'warning');
    } elseif ($user->getColumnsFromSQL(['id'], ['login' => $login]) || $user->getColumnsFromSQL(['id'], ['email' => $email])) {
        $user->addStatusMessage(_('This login or e-mail is already taken'), 'warning');
    } else {
        // The very first account administers the application.
        $first = empty($user->getColumnsFromSQL(['id']));
        $user->setDataValue('password', User::encryptPassword($password));
        $user->setDataValue('settings', json_encode($first ? ['admin' => true] : (object) []));
        $user->setDataValue('enabled', 1);

        if ($user->insertToSQL($user->getData())) {
            $user->addStatusMessage(_('Account created. You can sign in now.'), 'success');
            $oPage->redirect('login.php');

            exit;
        }
    }
}

$oPage->addToHeader(new Ui\PageTop(_('Sign Up')));
$form = new \Ease\TWB5\Form(['method' => 'post']);

foreach ($user->columns as $name => $column) {
    $form->addItem(new \Ease\TWB5\FormGroup($column['title'], new \Ease\Html\InputTag($name, htmlspecialchars((string) $user->getDataValue($name)), ['type' => $column['type'] === 'email' ? 'email' : 'text'])));
}

foreach (['password' => _('Password'), 'confirmation' => _('Password confirmation')] as $name => $title) {
    $form->addItem(new \Ease\TWB5\FormGroup($title, new \Ease\Html\InputTag($name, '', ['type' => 'password', 'required' => 'required', 'autocomplete' => 'new-password'])));
}

$form->addItem(new \Ease\TWB5\SubmitButton(_('Sign Up'), 'success'));
$oPage->container->addItem($form);

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
