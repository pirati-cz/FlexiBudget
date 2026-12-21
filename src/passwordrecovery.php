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
    $email = trim((string) ($_POST['email'] ?? ''));

    if (filter_var($email, \FILTER_VALIDATE_EMAIL)) {
        $user->loadFromSQL(['email' => $email]);

        if ($user->getId()) {
            $password = bin2hex(random_bytes(8));
            $mail = new \Ease\Mailer(
                $email,
                _('FlexiBudget password recovery'),
                sprintf(_("Login: %s\nNew password: %s"), $user->getDataValue('login'), $password),
            );
            $mail->setMailHeaders(['From' => \Ease\Shared::cfg('EMAIL_FROM', 'flexibudget@localhost')]);

            // Keep the old password unless the new one really left the server.
            if ($mail->send()) {
                $user->passwordChange($password);
            }
        }

        // Same answer for unknown addresses, so accounts cannot be probed.
        \Ease\Shared::user()->addStatusMessage(_('If the address is registered, a new password was sent to it'), 'info');
    }
}

$oPage->addToHeader(new Ui\PageTop(_('Password recovery')));
$form = new \Ease\TWB5\Form(['method' => 'post']);
$form->addItem(new \Ease\TWB5\FormGroup(_('e-mail'), new \Ease\Html\InputTag('email', '', ['type' => 'email', 'required' => 'required'])));
$form->addItem(new \Ease\TWB5\SubmitButton(_('Send new password'), 'warning'));
$oPage->container->addItem($form);

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
