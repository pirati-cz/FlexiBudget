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

// The link must not be built from the Host header, which the client chooses.
$baseUrl = rtrim((string) \Ease\Shared::cfg('APP_URL', ''), '/');

if (Ui\WebPage::isPosted()) {
    $email = trim((string) ($_POST['email'] ?? ''));

    if ($baseUrl === '') {
        \Ease\Shared::user()->addStatusMessage(_('Password recovery is not configured, ask the administrator'), 'warning');
    } elseif (filter_var($email, \FILTER_VALIDATE_EMAIL)) {
        $user = new User();
        $user->loadFromSQL(['email' => $email]);
        $token = $user->issueResetToken();

        if ($token !== null) {
            $mail = new \Ease\Mailer(
                $email,
                _('FlexiBudget password recovery'),
                sprintf(_("Login: %s\nSet a new password within an hour:\n%s"), $user->getDataValue('login'), $baseUrl.'/passwordreset.php?token='.$token),
            );
            $mail->setMailHeaders(['From' => \Ease\Shared::cfg('EMAIL_FROM', 'flexibudget@localhost')]);
            $mail->send();
        }

        // Same answer for unknown addresses, so accounts cannot be probed.
        \Ease\Shared::user()->addStatusMessage(_('If the address is registered, a reset link was sent to it'), 'info');
    }
}

$oPage->addToHeader(new Ui\PageTop(_('Password recovery')));
$form = new \Ease\TWB5\Form(['method' => 'post']);
$form->addItem(new \Ease\TWB5\FormGroup(_('e-mail'), new \Ease\Html\InputTag('email', '', ['type' => 'email', 'required' => 'required'])));
$form->addItem(new \Ease\TWB5\SubmitButton(_('Send reset link'), 'warning'));
$oPage->container->addItem($form);

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
