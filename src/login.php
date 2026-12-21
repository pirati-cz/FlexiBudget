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

if (Ui\WebPage::isPosted()) {
    $user = new User();

    if ($user->tryToLogin($_POST)) {
        session_regenerate_id(true);
        \Ease\Shared::user($user);
        $back = (string) Ui\WebPage::getRequestValue('backurl');
        // Only local paths are accepted as a return address.
        $oPage->redirect(preg_match('~^/(?![/\\\\])~', $back) ? $back : 'index.php');

        exit;
    }
}

$oPage->addToHeader(new Ui\PageTop(_('Sign In')));
$form = new \Ease\TWB5\Form(['method' => 'post']);
$form->addItem(new \Ease\TWB5\FormGroup(_('Login'), new \Ease\Html\InputTag('login', htmlspecialchars((string) ($_POST['login'] ?? '')), ['type' => 'text', 'required' => 'required'])));
$form->addItem(new \Ease\TWB5\FormGroup(_('Password'), new \Ease\Html\InputTag('password', '', ['type' => 'password', 'required' => 'required'])));
$form->addItem(new \Ease\TWB5\SubmitButton(_('Sign In'), 'success'));
$form->addItem(new \Ease\Html\ATag('passwordrecovery.php', _('Forgotten password?'), ['class' => 'ms-3']));

$row = new \Ease\TWB5\Row();
$row->addColumn(4, new \Ease\Html\ImgTag('images/password.png', _('Sign In'), ['class' => 'img-fluid']));
$row->addColumn(8, $form);
$oPage->container->addItem($row);

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
