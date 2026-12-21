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

namespace FlexiBudget\Ui;

/**
 * Top navigation bar.
 */
class MainMenu extends \Ease\TWB5\Navbar
{
    public function __construct()
    {
        parent::__construct(
            new \Ease\Html\ImgTag('images/poklad.svg', 'FlexiBudget', ['height' => '30']),
            'main-menu',
            ['class' => 'navbar-expand-lg bg-body-tertiary'],
        );
    }

    /**
     * The library toggler opens a "dropdown", which never unfolds the menu.
     */
    public function navBarToggler()
    {
        $toggler = parent::navBarToggler();
        $toggler->setTagProperties(['data-bs-toggle' => 'collapse']);

        return $toggler;
    }

    public function finalize(): void
    {
        $user = \Ease\Shared::user();

        if (method_exists($user, 'isLogged') && $user->isLogged()) {
            $this->addDropDownMenu('<i class="fa fa-wallet"></i> '._('Budget'), [
                'budget.php' => _('New Budget'),
                'budgets.php' => _('Budget listing'),
            ]);
            $this->addDropDownMenu('<i class="fa fa-lightbulb"></i> '._('Intend'), [
                'intend.php' => _('New Intend'),
                'intends.php' => _('Intend listing'),
            ]);
            $this->addDropDownMenu('<i class="fa fa-file-invoice"></i> '._('Request'), [
                'createinvoice.php' => _('Create new invoice'),
                'invoices.php' => _('Invoices'),
            ]);
            $this->addMenuItem(new \Ease\Html\ATag('users.php', '<i class="fa fa-users"></i> '._('Users'), ['class' => 'nav-link']));
            $this->addDropDownMenu('<i class="fa fa-user"></i> '.htmlspecialchars($user->getUserName()), [
                'user.php?id='.$user->getUserID() => _('My profile'),
                'settings.php' => _('Settings'),
                'changepassword.php' => _('Password Change'),
                'about.php' => _('About'),
                'logout.php' => _('Sign Off'),
            ]);
        } else {
            $this->addMenuItem(new \Ease\Html\ATag('about.php', _('About'), ['class' => 'nav-link']));
            $this->addMenuItem(new \Ease\Html\ATag('createaccount.php', _('Sign Up'), ['class' => 'nav-link']));
            $this->addMenuItem(new \Ease\Html\ATag('login.php', _('Sign In'), ['class' => 'nav-link']));
        }

        parent::finalize();
    }
}
